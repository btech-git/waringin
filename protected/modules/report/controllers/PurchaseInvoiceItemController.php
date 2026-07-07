<?php

class PurchaseInvoiceItemController extends Controller {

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
        $purchaseInvoiceItem = Search::bind(new PurchaseInvoiceItem('search'), isset($_GET['PurchaseInvoiceItem']) ? $_GET['PurchaseInvoiceItem'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $purchaseInvoiceSummary = new PurchaseInvoiceItemSummary($purchaseInvoiceItem->search());
        $purchaseInvoiceSummary->setupLoading();
        $purchaseInvoiceSummary->setupPaging($pageSize, $currentPage);
        $purchaseInvoiceSummary->setupSorting();
        $purchaseInvoiceSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($purchaseInvoiceSummary, $startDate, $endDate);
        }

        $this->render('summary', array(
            'purchaseInvoiceItem' => $purchaseInvoiceItem,
            'purchaseInvoiceSummary' => $purchaseInvoiceSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->totalInvoice;

        return $grandTotal;
    }

    protected function saveToExcel($purchaseInvoiceSummary, $startDate, $endDate) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Faktur Pembelian Barang');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Faktur Pembelian Barang');

        $worksheet->mergeCells('A1:L1');
        $worksheet->mergeCells('A2:L2');
        $worksheet->mergeCells('A3:L3');
        $worksheet->getStyle('A1:L3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:L3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Faktur Pembelian Barang');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:L4');
    
        $worksheet->getStyle("A6:L6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:L6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:L6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Faktur Pembelian #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Jatuh Tempo');
        $worksheet->setCellValue('E6', 'Receive #');
        $worksheet->setCellValue('F6', 'Tanggal Receive');
        $worksheet->setCellValue('G6', 'Catatan');
        $worksheet->setCellValue('H6', 'Nama Barang');
        $worksheet->setCellValue('I6', 'Satuan');
        $worksheet->setCellValue('J6', 'Jumlah');
        $worksheet->setCellValue('K6', 'Harga Satuan');
        $worksheet->setCellValue('L6', 'Total');

        $counter = 7;
        $number = 1;

        foreach ($purchaseInvoiceSummary->dataProvider->data as $header) {
    
                foreach ($header->receiveHeader->receiveDetailItems as $detail) {
                        $worksheet->setCellValue("A{$counter}", $number);
                        $number++;
                        $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                        $worksheet->setCellValue("D{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->due_date))));
                        $worksheet->setCellValue("E{$counter}", CHtml::encode($header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM)));
                        $worksheet->setCellValue("F{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->receiveHeader->date))));
                        $worksheet->setCellValue("G{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                        $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.product_name')));
                        $worksheet->setCellValue("I{$counter}", CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.unit.name')));
                        $worksheet->setCellValue("J{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))));
                        $worksheet->setCellValue("K{$counter}", 'Rp '. CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'purchaseDetailItem.unit_price'))));
                        $worksheet->setCellValue("L{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))));

                        $counter++;

            }

            $worksheet->getStyle("A{$counter}:L{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $worksheet->getStyle("F{$counter}:L{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("K{$counter}", 'Total');
            $worksheet->setCellValue("L{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->totalInvoice));

            $counter++;
            
            $worksheet->getStyle("F{$counter}:L{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("K{$counter}", 'DP 1 %');
            $worksheet->setCellValue("L{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->downpayment_1));

            $counter++;

        }

        $worksheet->getStyle("A{$counter}:L{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:L{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("K{$counter}:L{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("K{$counter}", 'Total Faktur Pembelian');
        $worksheet->setCellValue("L{$counter}", Yii::app()->numberFormatter->format('#,##0', CHtml::encode($this->reportGrandTotal($purchaseInvoiceSummary->dataProvider))));
       
        $counter++;

        for ($col = 'A'; $col !== 'L'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Faktur Pembelian Barang.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}