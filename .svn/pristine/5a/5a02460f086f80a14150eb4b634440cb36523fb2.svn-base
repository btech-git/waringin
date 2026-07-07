<?php

class JournalVoucherController extends Controller {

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
        $journalVoucherHeader = Search::bind(new JournalVoucherHeader('search'), isset($_GET['JournalVoucherHeader']) ? $_GET['JournalVoucherHeader'] : array());


        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $journalVoucherSummary = new JournalVoucherSummary($journalVoucherHeader->search());
        $journalVoucherSummary->setupLoading();
        $journalVoucherSummary->setupPaging($pageSize, $currentPage);
        $journalVoucherSummary->setupSorting();
        $journalVoucherSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($journalVoucherSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'journalVoucherHeader' => $journalVoucherHeader,
            'journalVoucherSummary' => $journalVoucherSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function reportGrandTotalDebit($dataProvider) {
        $totalDebit = 0.00;

        foreach ($dataProvider->data as $data)
            $totalDebit += $data->totalDebit;

        return $totalDebit;
    }

    protected function reportGrandTotalKredit($dataProvider) {
        $totalKredit = 0.00;

        foreach ($dataProvider->data as $data)
            $totalKredit += $data->totalKredit;

        return $totalKredit;
    }

    protected function saveToExcel($journalVoucherSummary, $startDate, $endDate) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Jurnal Umum');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Jurnal Umum');

        $worksheet->mergeCells('A1:I1');
        $worksheet->mergeCells('A2:I2');
        $worksheet->mergeCells('A3:I3');
        $worksheet->getStyle('A1:I3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:I3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Jurnal Umum');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:I4');
    
        $worksheet->getStyle("A6:I6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:I6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:I6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Jurnal #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Catatan');
        $worksheet->setCellValue('E6', 'Kode Akun');
        $worksheet->setCellValue('F6', 'Nama Akun');
        $worksheet->setCellValue('G6', 'Memo');
        $worksheet->setCellValue('H6', 'Debit');
        $worksheet->setCellValue('I6', 'Kredit');
    
        $counter = 7;
        $number = 1;

        foreach ($journalVoucherSummary->dataProvider->data as $header) {
    
                foreach ($header->journalVoucherDetails as $detail) {
                    $worksheet->setCellValue("A{$counter}", $number);
                    $number++;
                    $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(JournalVoucherHeader::CN_CONSTANT)));
                    $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                    $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                    $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($detail, 'account.code')));
                    $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($detail, 'account.name')));
                    $worksheet->setCellValue("G{$counter}", CHtml::encode(CHtml::value($detail, 'description')));
                    $worksheet->setCellValue("H{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'debit'))));
                    $worksheet->setCellValue("I{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'credit'))));
                    $counter++;
                }

        }
        $worksheet->getStyle("A{$counter}:I{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:I{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("G{$counter}:I{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("G{$counter}", 'Total');
        $worksheet->setCellValue("H{$counter}", Yii::app()->numberFormatter->format('#,##0', CHtml::encode($this->reportGrandTotalDebit($journalVoucherSummary->dataProvider))));
        $worksheet->setCellValue("I{$counter}", Yii::app()->numberFormatter->format('#,##0', CHtml::encode($this->reportGrandTotalKredit($journalVoucherSummary->dataProvider))));


        $counter++;

        for ($col = 'A'; $col !== 'I'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Jurnal Umum.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}