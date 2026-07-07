<?php

class ClassifyController extends Controller {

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
        $classifyHeader = Search::bind(new ClassifyHeader('search'), isset($_GET['ClassifyHeader']) ? $_GET['ClassifyHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $classifySummary = new ClassifySummary($classifyHeader->search());
        $classifySummary->setupLoading();
        $classifySummary->setupPaging($pageSize, $currentPage);
        $classifySummary->setupSorting();
        $classifySummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($classifySummary, $startDate, $endDate);
        }

        $this->render('summary', array(
            'classifyHeader' => $classifyHeader,
            'classifySummary' => $classifySummary,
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

    protected function saveToExcel($classifySummary, $startDate, $endDate) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Sortir Barang');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Sortir Barang');

        $worksheet->mergeCells('A1:P1');
        $worksheet->mergeCells('A2:P2');
        $worksheet->mergeCells('A3:P3');
        $worksheet->getStyle('A1:P3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:P3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Sortir Barang');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:P4');
    
        $worksheet->getStyle("A6:P6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:P6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:P6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Sortir #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Receive #');
        $worksheet->setCellValue('E6', 'Tanggal Penerimaan');
        $worksheet->setCellValue('F6', 'Catatan');
        $worksheet->setCellValue('G6', 'Nama Barang');
        $worksheet->setCellValue('H6', 'Kategori');
        $worksheet->setCellValue('I6', 'Jumlah');
        $worksheet->setCellValue('J6', 'Kategori');
        $worksheet->setCellValue('K6', 'Berat Label');
        $worksheet->setCellValue('L6', 'Berat Air');
        $worksheet->setCellValue('M6', 'Berat PVC');
        $worksheet->setCellValue('N6', 'Berat Botol');
        $worksheet->setCellValue('O6', 'Berat Karung');
        $worksheet->setCellValue('P6', 'Berat Lainnya');
    
        $counter = 7;
        $number = 1;

        foreach ($classifySummary->dataProvider->data as $header) {
    
                foreach ($header->classifyDetails as $detail) {

                        $worksheet->setCellValue("A{$counter}", $number);
                        $number++;
                        $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(ClassifyHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                        $worksheet->setCellValue("D{$counter}", CHtml::encode($header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT)));
                        $worksheet->setCellValue("E{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->receiveHeader->date))));
                        $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                        $worksheet->setCellValue("G{$counter}", CHtml::encode(CHtml::value($detail, 'product.name')));
                        $worksheet->setCellValue("H{$counter}", CHtml::encode(CHtml::value($detail, 'product.productCategory.name')));
                        $worksheet->setCellValue("I{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight'))));
                        $counter++;

                foreach ($header->classifyWastes as $wastes) {
                        $worksheet->setCellValue("J{$counter}", CHtml::encode(CHtml::value($wastes, 'productCategory.name')));
                        $worksheet->setCellValue("K{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($wastes, 'weight_label'))));
                        $worksheet->setCellValue("L{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($wastes, 'weight_water'))));
                        $worksheet->setCellValue("M{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($wastes, 'weight_pvc'))));
                        $worksheet->setCellValue("N{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($wastes, 'weight_bottle'))));
                        $worksheet->setCellValue("O{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_sack'))));
                        $worksheet->setCellValue("P{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_others'))));
                }
            }
        }
       
        $counter++;

        for ($col = 'A'; $col !== 'P'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Sortir Barang.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }



}