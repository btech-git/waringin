<?php

class PurchaseInvoiceController extends Controller {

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
        $purchaseInvoice = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $purchaseInvoiceSummary = new PurchaseInvoiceSummary($purchaseInvoice->search());
        $purchaseInvoiceSummary->setupLoading();
        $purchaseInvoiceSummary->setupPaging($pageSize, $currentPage);
        $purchaseInvoiceSummary->setupSorting();
        $purchaseInvoiceSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($purchaseInvoiceSummary, $startDate, $endDate);
        }

        $this->render('summary', array(
            'purchaseInvoice' => $purchaseInvoice,
            'purchaseInvoiceSummary' => $purchaseInvoiceSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->grandTotal;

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
        $documentProperties->setTitle('Laporan Faktur Pembelian Bahan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Faktur Pembelian Bahan');

        $worksheet->mergeCells('A1:U1');
        $worksheet->mergeCells('A2:U2');
        $worksheet->mergeCells('A3:U3');
        $worksheet->getStyle('A1:U3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:U3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Faktur Pembelian Bahan');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:U4');
    
        $worksheet->getStyle("A6:U6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:U6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:U6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Faktur Pembelian #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Catatan');
        $worksheet->setCellValue('E6', 'Sortir #');
        $worksheet->setCellValue('F6', 'Tanggal Sortir');
        $worksheet->setCellValue('G6', 'Nama Barang');
        $worksheet->setCellValue('H6', 'Kategori');
        $worksheet->setCellValue('I6', 'Jumlah');
        $worksheet->setCellValue('J6', 'Harga Satuan');
        $worksheet->setCellValue('K6', 'Total');
        $worksheet->setCellValue('L6', 'Kategori');
        $worksheet->setCellValue('M6', 'Berat Label');
        $worksheet->setCellValue('N6', 'Berat Air');
        $worksheet->setCellValue('O6', 'Berat PVC');
        $worksheet->setCellValue('P6', 'Berat Botol');
        $worksheet->setCellValue('Q6', 'Berat Karung');
        $worksheet->setCellValue('R6', 'Berat Lainnya');
        $worksheet->setCellValue('S6', 'Total Berat');
        $worksheet->setCellValue('T6', 'Harga Satuan');
        $worksheet->setCellValue('U6', 'Total Harga');
    
        $counter = 7;
        $number = 1;

        foreach ($purchaseInvoiceSummary->dataProvider->data as $header) {
    
                foreach ($header->purchaseInvoiceDetails as $detail) {
                        $worksheet->setCellValue("A{$counter}", $number);
                        $number++;
                        $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                        $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                        $worksheet->setCellValue("E{$counter}", CHtml::encode($header->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("F{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->classifyHeader->date))));
                        $worksheet->setCellValue("G{$counter}", CHtml::encode(CHtml::value($detail, 'classifyDetail.product.name')));
                        $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')));
                        $worksheet->setCellValue("I{$counter}", CHtml::encode(CHtml::value($detail, 'classifyDetail.weight')));
                        $worksheet->setCellValue("J{$counter}", 'Rp ' . CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))));
                        $worksheet->setCellValue("K{$counter}",  'Rp '. CHtml::encode(CHtml::value($detail, 'classifyDetail.total')));
                        $worksheet->setCellValue("T{$counter}", 'Rp ');
                        $worksheet->setCellValue("U{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalClassify'))));

                        $counter++;

                foreach ($header->classifyHeader->classifyWastes as $wastes) {
                        $worksheet->setCellValue("L{$counter}", CHtml::encode(CHtml::value($wastes, 'productCategory.name')));
                        $worksheet->setCellValue("M{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($wastes, 'weight_label'))));
                        $worksheet->setCellValue("N{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($wastes, 'weight_water'))));
                        $worksheet->setCellValue("O{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($wastes, 'weight_pvc'))));
                        $worksheet->setCellValue("P{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($wastes, 'weight_bottle'))));
                        $worksheet->setCellValue("Q{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_sack'))));
                        $worksheet->setCellValue("R{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_others'))));
                        $worksheet->setCellValue("S{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total_weight'))));
                }

            }

            $worksheet->getStyle("S{$counter}:U{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("S{$counter}", 'Total Sortir');
            $worksheet->setCellValue("T{$counter}", 'Rp');
            $worksheet->setCellValue("U{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->totalClassify));

            $counter++;

            $worksheet->getStyle("A{$counter}:U{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $worksheet->getStyle("S{$counter}:U{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("S{$counter}", 'Ongkos Kirim');
            $worksheet->setCellValue("T{$counter}", 'Rp');
            $worksheet->setCellValue("U{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->classifyHeader->receiveHeader->purchaseHeader->delivery_cost));

            $counter++;

            $worksheet->getStyle("A{$counter}:U{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $worksheet->getStyle("S{$counter}:U{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("S{$counter}", 'Biaya Lain-lain');
            $worksheet->setCellValue("T{$counter}", 'Rp');
            $worksheet->setCellValue("U{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->classifyHeader->receiveHeader->purchaseHeader->other_cost));

            $counter++;

            $worksheet->getStyle("A{$counter}:U{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $worksheet->getStyle("S{$counter}:U{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("S{$counter}", 'DP 1');
            $worksheet->setCellValue("T{$counter}", 'Rp');
            $worksheet->setCellValue("U{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->classifyHeader->receiveHeader->purchaseHeader->downpayment_1));

            $counter++;

            $worksheet->getStyle("S{$counter}:U{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("S{$counter}", 'DP 2');
            $worksheet->setCellValue("T{$counter}", 'Rp');
            $worksheet->setCellValue("U{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->downpayment_2));

            $counter++;

            $worksheet->getStyle("S{$counter}:U{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("S{$counter}", 'Grand Total');
            $worksheet->setCellValue("T{$counter}", 'Rp');
            $worksheet->setCellValue("U{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->grandTotal));

            $counter++;


        }

        $worksheet->getStyle("A{$counter}:U{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:U{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("S{$counter}:U{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("S{$counter}", 'Total Pembelian');
        $worksheet->setCellValue("T{$counter}", 'Rp');
        $worksheet->setCellValue("U{$counter}", Yii::app()->numberFormatter->format('#,##0', CHtml::encode($this->reportGrandTotal($purchaseInvoiceSummary->dataProvider))));
       
        $counter++;

        for ($col = 'A'; $col !== 'P'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Faktur Pembelian Bahan.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}