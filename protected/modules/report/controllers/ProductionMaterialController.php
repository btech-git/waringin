<?php

class ProductionMaterialController extends Controller {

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
        $productionMaterialHeader = Search::bind(new ProductionMaterialHeader('search'), isset($_GET['ProductionMaterialHeader']) ? $_GET['ProductionMaterialHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $productionMaterialSummary = new ProductionMaterialSummary($productionMaterialHeader->search());
        $productionMaterialSummary->setupLoading();
        $productionMaterialSummary->setupPaging($pageSize, $currentPage);
        $productionMaterialSummary->setupSorting();
        $productionMaterialSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($productionMaterialSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'productionMaterialHeader' => $productionMaterialHeader,
            'productionMaterialSummary' => $productionMaterialSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }


    protected function saveToExcel($productionMaterialSummary, $startDate, $endDate) {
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

        $worksheet->mergeCells('A1:L1');
        $worksheet->mergeCells('A2:L2');
        $worksheet->mergeCells('A3:L3');
        $worksheet->getStyle('A1:L3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:L3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Bon Pengiriman Bahan Baku');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:L4');
    
        $worksheet->getStyle("A6:L6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:L6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:L6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'PMA #');
        $worksheet->setCellValue('C6', 'Tanggal Pengiriman');
        $worksheet->setCellValue('D6', 'Catatan');
        $worksheet->setCellValue('E6', 'REQ #');
        $worksheet->setCellValue('F6', 'Tanggal Permintaan');
        $worksheet->setCellValue('G6', 'Nama Barang');
        $worksheet->setCellValue('H6', 'Jumlah Permintaan');
        $worksheet->setCellValue('I6', 'Belum Kirim');
        $worksheet->setCellValue('J6', 'Jumlah Kirim');
        $worksheet->setCellValue('K6', 'Berat');
        $worksheet->setCellValue('L6', 'Satuan');

        $counter = 7;
        $number = 1;

        $grandTotal = 0;

        foreach ($productionMaterialSummary->dataProvider->data as $header) {

                $subTotal = 0;
    
                foreach ($header->productionMaterialDetails as $detail) {
                        $worksheet->setCellValue("A{$counter}", $number);
                        $number++;
                        $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(ProductionMaterialHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                        $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                        $worksheet->setCellValue("E{$counter}", CHtml::encode($header->productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("F{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->productionRequestHeader->date_request))));
                        $worksheet->setCellValue("G{$counter}", CHtml::encode(CHtml::value($detail, 'productionRequestDetail.product.name')));
                        $worksheet->setCellValue("H{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'productionRequestDetail.quantity'))));
                        $worksheet->setCellValue("I{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'productionRequestQuantityRemaining'))));
                        $worksheet->setCellValue("J{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'quantity'))));
                        $worksheet->setCellValue("K{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))));
                        $worksheet->setCellValue("L{$counter}", CHtml::encode(CHtml::value($detail, 'productionRequestDetail.product.unit.name')));

                        $subTotal += $detail->quantity;


                        $counter++;

            }

            $grandTotal += $subTotal;
        }

        $worksheet->getStyle("A{$counter}:L{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:L{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("I{$counter}:J{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("I{$counter}", 'Total');
        $worksheet->setCellValue("J{$counter}", Yii::app()->numberFormatter->format('#,##0',$grandTotal));
       
        $counter++;

        for ($col = 'A'; $col !== 'J'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Bon Penerimaan Bahan Baku.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}