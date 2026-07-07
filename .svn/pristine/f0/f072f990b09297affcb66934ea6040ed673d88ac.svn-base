<?php

class ProductionReceiveController extends Controller {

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
        $productionReceiveHeader = Search::bind(new ProductionReceiveHeader('search'), isset($_GET['ProductionReceiveHeader']) ? $_GET['ProductionReceiveHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $productionReceiveSummary = new ProductionReceiveSummary($productionReceiveHeader->search());
        $productionReceiveSummary->setupLoading();
        $productionReceiveSummary->setupPaging($pageSize, $currentPage);
        $productionReceiveSummary->setupSorting();
        $productionReceiveSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($productionReceiveSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'productionReceiveHeader' => $productionReceiveHeader,
            'productionReceiveSummary' => $productionReceiveSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function saveToExcel($productionReceiveSummary, $startDate, $endDate) {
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
        $worksheet->setCellValue('A2', 'Laporan Bukti Penerimaan Barang Jadi');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:L4');
    
        $worksheet->getStyle("A6:L6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:L6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:L6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'PRCV #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Tanggal Produksi');
        $worksheet->setCellValue('E6', 'REQ #');
        $worksheet->setCellValue('F6', 'Employee');
        $worksheet->setCellValue('G6', 'Catatan');
        $worksheet->setCellValue('H6', 'Nama Barang');
        $worksheet->setCellValue('I6', 'Satuan');
        $worksheet->setCellValue('J6', 'Jumlah Terima');
        $worksheet->setCellValue('K6', 'Berat Terima');
        $worksheet->setCellValue('L6', 'Memo');

        $counter = 7;
        $number = 1;

        $grandTotalQuantity = 0;
        $grandTotalWeight = 0;


        foreach ($productionReceiveSummary->dataProvider->data as $header) {

                $subTotalQuantity = 0;
                $subTotalWeight = 0;

    
                foreach ($header->productionReceiveDetails as $detail) {
                        $worksheet->setCellValue("A{$counter}", $number);
                        $number++;
                        $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(ProductionReceiveHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                        $worksheet->setCellValue("D{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date_production))));
                        $worksheet->setCellValue("E{$counter}", CHtml::encode($header->productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($header, 'employee.name')));
                        $worksheet->setCellValue("G{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                        $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($detail, 'item.name')));
                        $worksheet->setCellValue("I{$counter}", CHtml::encode(CHtml::value($detail, 'item.unit.name')));
                        $worksheet->setCellValue("J{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'quantity'))));
                        $worksheet->setCellValue("K{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))));
                        $worksheet->setCellValue("L{$counter}", CHtml::encode(CHtml::value($detail, 'memo')));


                        $counter++;
                        $subTotalQuantity += $detail->quantity;
                        $subTotalWeight += $detail->weight;

            }
            $grandTotalQuantity += $subTotalQuantity;
            $grandTotalWeight += $subTotalWeight;
        }

        $worksheet->getStyle("A{$counter}:L{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:L{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("I{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("I{$counter}", 'Total');
        $worksheet->setCellValue("J{$counter}", Yii::app()->numberFormatter->format('#,##0',$grandTotalQuantity));
        $worksheet->setCellValue("K{$counter}", Yii::app()->numberFormatter->format('#,##0',$grandTotalWeight));
       
        $counter++;

        for ($col = 'A'; $col !== 'J'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Bukti Penerimaan Bahan Jadi.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}