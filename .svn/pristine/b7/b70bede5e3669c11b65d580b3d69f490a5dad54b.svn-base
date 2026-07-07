<?php

class PurchasePayController extends Controller {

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
        $model = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $dataProvider = $model->search();

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $purchasePaySummary = new PurchasePaySummary($model->search());
        $purchasePaySummary->setupLoading();
        $purchasePaySummary->setupPaging($pageSize, $currentPage);
        $purchasePaySummary->setupSorting();
        $purchasePaySummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($purchasePaySummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'model' => $model,
            'purchasePaySummary' => $purchasePaySummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }


    protected function saveToExcel($purchasePaySummary, $startDate, $endDate) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Pembayaran');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Pembayaran');

        $worksheet->mergeCells('A1:M1');
        $worksheet->mergeCells('A2:M2');
        $worksheet->mergeCells('A3:M3');
        $worksheet->getStyle('A1:M3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:M3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Pembayaran Pembelian Bahan');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:M4');
    
        $worksheet->getStyle("A6:M6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:M6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:K6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Invoice #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Jatuh Tempo');
        $worksheet->setCellValue('E6', 'PO #');
        $worksheet->setCellValue('F6', 'Supplier');
        $worksheet->setCellValue('G6', 'Total Harga Sortir');
        $worksheet->setCellValue('H6', 'Biaya Lain-lain');
        $worksheet->setCellValue('I6', 'DP 1');
        $worksheet->setCellValue('J6', 'DP 2');
        $worksheet->setCellValue('K6', 'Grand Total');
        $worksheet->setCellValue('L6', 'Is Inactive');
        $worksheet->setCellValue('M6', 'Status');
    
        $counter = 7;
        $number = 1;

        foreach ($purchasePaySummary->dataProvider->data as $header) {
    
                    $worksheet->setCellValue("A{$counter}", $number);
                    $number++;
                    $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)));
                    $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                    $worksheet->setCellValue("D{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->due_date))));
                    $worksheet->setCellValue("E{$counter}", CHtml::encode($header->classifyHeader->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)));
                    $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($header, 'classifyHeader.receiveHeader.purchaseHeader.supplier.name')));
                    $worksheet->setCellValue("G{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'sub_total'))));
                    $worksheet->setCellValue("H{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'miscellaneous_fee'))));
                    $worksheet->setCellValue("I{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_1'))));
                    $worksheet->setCellValue("J{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_2'))));
                    $worksheet->setCellValue("K{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grand_total'))));
                    $worksheet->setCellValue("L{$counter}", CHtml::encode((CHtml::value($header, "is_inactive") == 0) ? "Active" : "Inactive"));
                    $worksheet->setCellValue("M{$counter}", CHtml::encode((CHtml::value($header, "is_paid") == 1) ? "Paid" : "Pay"));
                    $counter++;
        }

        $counter++;

        for ($col = 'A'; $col !== 'M'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Pembayaran Penerimaan Bahan.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}