<?php

class ProductionRequestController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('administrator')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $productionRequestHeader = Search::bind(new ProductionRequestHeader('search'), isset($_GET['ProductionRequestHeader']) ? $_GET['ProductionRequestHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $productionRequestSummary = new ProductionRequestSummary($productionRequestHeader->search());
        $productionRequestSummary->setupLoading();
        $productionRequestSummary->setupPaging($pageSize, $currentPage);
        $productionRequestSummary->setupSorting();
        $productionRequestSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($productionRequestSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'productionRequestHeader' => $productionRequestHeader,
            'productionRequestSummary' => $productionRequestSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function reportGrandTotalQuantity($dataProvider) {
        $grandTotalQuantity = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotalQuantity += $data->totalQuantity;

        return $grandTotalQuantity;
    }

    protected function reportGrandTotalWeight($dataProvider) {
        $grandTotalWeight = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotalWeight += $data->totalWeight;

        return $grandTotalWeight;
    }

    protected function saveToExcel($productionRequestSummary, $startDate, $endDate) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Bon');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Bon');

        $worksheet->mergeCells('A1:J1');
        $worksheet->mergeCells('A2:J2');
        $worksheet->mergeCells('A3:J3');
        $worksheet->getStyle('A1:J3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:J3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Bon Permintaan Bahan Baku');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:J4');
    
        $worksheet->getStyle("A6:J6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:J6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:J6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'REQ #');
        $worksheet->setCellValue('C6', 'Tanggal Produksi');
        $worksheet->setCellValue('D6', 'Tanggal Permintaan');
        $worksheet->setCellValue('E6', 'Catatan');
        $worksheet->setCellValue('F6', 'Nama Barang');
        $worksheet->setCellValue('G6', 'Kategori');
        $worksheet->setCellValue('H6', 'Jumlah');
        $worksheet->setCellValue('I6', 'Berat');
        $worksheet->setCellValue('J6', 'Ukuran');

        $counter = 7;
        $number = 1;

        foreach ($productionRequestSummary->dataProvider->data as $header) {
    
                foreach ($header->productionRequestDetails as $detail) {
                        $worksheet->setCellValue("A{$counter}", $number);
                        $number++;
                        $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date_production))));
                        $worksheet->setCellValue("D{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date_request))));
                        $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                        $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($detail, 'product.name')));
                        $worksheet->setCellValue("G{$counter}", CHtml::encode(CHtml::value($detail, 'product.productCategory.name')));
                        $worksheet->setCellValue("H{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'quantity'))));
                        $worksheet->setCellValue("I{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))));
                        $worksheet->setCellValue("J{$counter}", CHtml::encode(CHtml::value($detail, 'product.unit.name')));


                        $counter++;

            }

            $worksheet->getStyle("A{$counter}:J{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $worksheet->getStyle("G{$counter}:I{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("G{$counter}", 'Total');
            $worksheet->setCellValue("H{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->totalQuantity));
            $worksheet->setCellValue("I{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->totalWeight));

            $counter++;
            
        }

        $worksheet->getStyle("A{$counter}:J{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:J{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("G{$counter}:I{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("G{$counter}", 'Total');
        $worksheet->setCellValue("H{$counter}", Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode($this->reportGrandTotalQuantity($productionRequestSummary->dataProvider))));
        $worksheet->setCellValue("I{$counter}", Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode($this->reportGrandTotalWeight($productionRequestSummary->dataProvider))));
       
        $counter++;

        for ($col = 'A'; $col !== 'M'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Bon Permintaan Bahan Baku.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}