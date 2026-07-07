<?php

class SaleReceiptController extends Controller {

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
        $saleReceiptHeader = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());


        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $saleReceiptSummary = new SaleReceiptSummary($saleReceiptHeader->search());
        $saleReceiptSummary->setupLoading();
        $saleReceiptSummary->setupPaging($pageSize, $currentPage);
        $saleReceiptSummary->setupSorting();
        $saleReceiptSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($saleReceiptSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'saleReceiptHeader' => $saleReceiptHeader,
            'saleReceiptSummary' => $saleReceiptSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function reportTotal($dataProvider) {
        $total = 0.00;

        foreach ($dataProvider->data as $data)
            $total += $data->total;

        return $total;
    }

    protected function saveToExcel($saleReceiptSummary, $startDate, $endDate) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Tanda Terima Penjualan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Tanda Terima Penjualan');

        $worksheet->mergeCells('A1:L1');
        $worksheet->mergeCells('A2:L2');
        $worksheet->mergeCells('A3:L3');
        $worksheet->getStyle('A1:L3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:L3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Tanda Terima Penjualan');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:L4');
    
        $worksheet->getStyle("A6:L6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:L6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:L6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'SRCP #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Jatuh Tempo');
        $worksheet->setCellValue('E6', 'Customer');
        $worksheet->setCellValue('F6', 'Catatan');
        $worksheet->setCellValue('G6', 'Invoice #');
        $worksheet->setCellValue('H6', 'Tanggal Invoice');
        $worksheet->setCellValue('I6', 'Jatuh Tempo');
        $worksheet->setCellValue('J6', 'Jumlah');
        $worksheet->setCellValue('K6', 'Memo');
        $worksheet->setCellValue('L6', 'Total');
    
        $counter = 7;
        $number = 1;

        foreach ($saleReceiptSummary->dataProvider->data as $header) {
    
                foreach ($header->saleReceiptDetails as $detail) {
                    $worksheet->setCellValue("A{$counter}", $number);
                    $number++;
                    $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)));
                    $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                    $worksheet->setCellValue("D{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->due_date))));
                    $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($header, 'customer.company')));
                    $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                    $worksheet->setCellValue("G{$counter}", CHtml::encode($detail->saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT)));
                    $worksheet->setCellValue("H{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($detail->saleInvoice->date))));
                    $worksheet->setCellValue("I{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($detail->saleInvoice->due_date))));
                    $worksheet->setCellValue("J{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleInvoice.quantity'))));
                    $worksheet->setCellValue("K{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'memo'))));
                    $worksheet->setCellValue("L{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleInvoice.total'))));
                    $counter++;
                }

        }
        $worksheet->getStyle("A{$counter}:L{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:L{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("K{$counter}:L{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("K{$counter}", 'Total Penjualan');
        $worksheet->setCellValue("L{$counter}", Yii::app()->numberFormatter->format('#,##0', CHtml::encode($this->reportTotal($saleReceiptSummary->dataProvider))));


        $counter++;

        for ($col = 'A'; $col !== 'L'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Tanda Terima Penjualan.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}