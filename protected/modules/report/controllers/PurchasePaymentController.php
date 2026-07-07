<?php

class PurchasePaymentController extends Controller {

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
        $model = Search::bind(new PurchaseInvoiceItem('search'), isset($_GET['PurchaseInvoiceItem']) ? $_GET['PurchaseInvoiceItem'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $dataProvider = $model->search();

        $dataProvider->criteria->with = array(
            'receiveHeader:resetScope' => array(
                'with' => array(
                    'purchaseHeader:resetScope' => array(
                        'with' => array(
                            'supplier:resetScope'
                        )
                    )
                )
            ),
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $purchasePaymentSummary = new PurchasePaymentSummary($model->search());
        $purchasePaymentSummary->setupLoading();
        $purchasePaymentSummary->setupPaging($pageSize, $currentPage);
        $purchasePaymentSummary->setupSorting();
        $purchasePaymentSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($purchasePaymentSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'model' => $model,
            'purchasePaymentSummary' => $purchasePaymentSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }


    protected function saveToExcel($purchasePaymentSummary, $startDate, $endDate) {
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

        $worksheet->mergeCells('A1:I1');
        $worksheet->mergeCells('A2:I2');
        $worksheet->mergeCells('A3:I3');
        $worksheet->getStyle('A1:I3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:I3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Pembayaran Pembelian Barang');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:I4');
    
        $worksheet->getStyle("A6:I6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:I6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:I6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Invoice #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Jatuh Tempo');
        $worksheet->setCellValue('E6', 'Penerimaan #');
        $worksheet->setCellValue('F6', 'Supplier');
        $worksheet->setCellValue('G6', 'DP 1');
        $worksheet->setCellValue('H6', 'Grand Total');
        $worksheet->setCellValue('I6', 'Status');
    
        $counter = 7;
        $number = 1;

        foreach ($purchasePaymentSummary->dataProvider->data as $header) {
    
                    $worksheet->setCellValue("A{$counter}", $number);
                    $number++;
                    $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(PurchaseInvoiceItem::CN_CONSTANT)));
                    $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                    $worksheet->setCellValue("D{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->due_date))));
                    $worksheet->setCellValue("E{$counter}", CHtml::encode($header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM)));
                    $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($header, 'receiveHeader.purchaseHeader.supplier.name')));
                    $worksheet->setCellValue("G{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_1'))));
                    $worksheet->setCellValue("H{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grand_total'))));
                    $worksheet->setCellValue("I{$counter}", CHtml::encode((CHtml::value($header, "is_paid") == 1) ? "Paid" : "Pay"));
                    $counter++;
        }

        $counter++;

        for ($col = 'A'; $col !== 'I'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Pembayaran Penerimaan Barang.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}