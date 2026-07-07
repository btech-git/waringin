<?php

class PressController extends Controller {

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
        $pressHeader = Search::bind(new PressHeader('search'), isset($_GET['PressHeader']) ? $_GET['PressHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $pressSummary = new PressSummary($pressHeader->search());
        $pressSummary->setupLoading();
        $pressSummary->setupPaging($pageSize, $currentPage);
        $pressSummary->setupSorting();
        $pressSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($pressSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'pressHeader' => $pressHeader,
            'pressSummary' => $pressSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function reportGrandTotal($dataProvider) {
        $grandTotal = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotal += $data->totalWeight;

        return $grandTotal;
    }

    protected function saveToExcel($pressSummary, $startDate, $endDate) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Barang Press');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Barang Press');

        $worksheet->mergeCells('A1:M1');
        $worksheet->mergeCells('A2:M2');
        $worksheet->mergeCells('A3:M3');
        $worksheet->getStyle('A1:M3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:M3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Barang Press');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:M4');
    
        $worksheet->getStyle("A6:M6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:M6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:M6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Penjualan #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Sortir #');
        $worksheet->setCellValue('E6', 'Tanggal Sortir');
        $worksheet->setCellValue('F6', 'Supplier');
        $worksheet->setCellValue('G6', 'Catatan');
        $worksheet->setCellValue('H6', 'Jenis Bale');
        $worksheet->setCellValue('I6', 'Berat Sortir');
        $worksheet->setCellValue('J6', 'Jumlah Bale');
        $worksheet->setCellValue('K6', 'Berat Bale');
        $worksheet->setCellValue('L6', 'Satuan');
        $worksheet->setCellValue('M6', 'Memo');

        $counter = 7;
        $number = 1;

        foreach ($pressSummary->dataProvider->data as $header) {
    
                foreach ($header->pressDetailProducts as $detail) {
                        $worksheet->setCellValue("A{$counter}", $number);
                        $number++;
                        $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(PressHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                        $worksheet->setCellValue("D{$counter}", CHtml::encode($header->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("E{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->classifyHeader->date))));
                        $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($header, 'classifyHeader.receiveHeader.purchaseHeader.supplier.name')));
                        $worksheet->setCellValue("G{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                        $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($detail, 'classifyDetail.product.name')));
                        $worksheet->setCellValue("I{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'classifyDetail.weight'))));
                        $worksheet->setCellValue("J{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'quantity'))));
                        $worksheet->setCellValue("K{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))));
                        $worksheet->setCellValue("L{$counter}", CHtml::encode(CHtml::value($detail, 'classifyDetail.product.unit.name')));
                        $worksheet->setCellValue("M{$counter}", CHtml::encode(CHtml::value($detail, 'memo')));


                        $counter++;

            }

            $worksheet->getStyle("A{$counter}:M{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $worksheet->getStyle("I{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $worksheet->setCellValue("I{$counter}", 'Total Berat');
            $worksheet->setCellValue("J{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->totalQuantity));
            $worksheet->setCellValue("K{$counter}", Yii::app()->numberFormatter->format('#,##0.00', $header->totalWeight));

            $counter++;
            
        }

        /*$worksheet->getStyle("A{$counter}:M{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:M{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("I{$counter}:K{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("I{$counter}", 'Total Berat');
        $worksheet->setCellValue("J{$counter}", Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode($this->reportGrandTotal($pressSummary->dataProvider))));
        $worksheet->setCellValue("K{$counter}", Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode($this->reportGrandTotal($purchaseInvoiceSummary->dataProvider))));*/
       
        $counter++;

        for ($col = 'A'; $col !== 'M'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Barang Press.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}