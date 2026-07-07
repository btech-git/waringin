<?php

class ExpenseController extends Controller {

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
        $expenseHeader = Search::bind(new ExpenseHeader('search'), isset($_GET['ExpenseHeader']) ? $_GET['ExpenseHeader'] : array());


        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $expenseSummary = new ExpenseSummary($expenseHeader->search());
        $expenseSummary->setupLoading();
        $expenseSummary->setupPaging($pageSize, $currentPage);
        $expenseSummary->setupSorting();
        $expenseSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($expenseSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'expenseHeader' => $expenseHeader,
            'expenseSummary' => $expenseSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function reportGrandTotal($dataProvider) {
        $totalExpense = 0.00;

        foreach ($dataProvider->data as $data)
            $totalExpense += $data->totalExpense;

        return $totalExpense;
    }

    protected function saveToExcel($expenseSummary, $startDate, $endDate) {
        $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
        $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Pengeluaran Kas Bank');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Pengeluaran Kas Bank');

        $worksheet->mergeCells('A1:G1');
        $worksheet->mergeCells('A2:G2');
        $worksheet->mergeCells('A3:G3');
        $worksheet->getStyle('A1:G3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:G3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Pengeluaran Kas / Bank');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:G4');
    
        $worksheet->getStyle("A6:G6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:G6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:G6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Pengeluaran #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Catatan');
        $worksheet->setCellValue('E6', 'Nama Akun');
        $worksheet->setCellValue('F6', 'Keterangan');
        $worksheet->setCellValue('G6', 'Jumlah');
    
        $counter = 7;
        $number = 1;

        foreach ($expenseSummary->dataProvider->data as $header) {
    
                foreach ($header->expenseDetails as $detail) {
                    $worksheet->setCellValue("A{$counter}", $number);
                    $number++;
                    $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(ExpenseHeader::CN_CONSTANT)));
                    $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                    $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                    $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($detail, 'account.name')));
                    $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($detail, 'description')));
                    $worksheet->setCellValue("G{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'amount'))));
                    $counter++;
                }

        }
        $worksheet->getStyle("A{$counter}:G{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:G{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("F{$counter}:G{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("F{$counter}", 'Total Pengeluaran');
        $worksheet->setCellValue("G{$counter}", Yii::app()->numberFormatter->format('#,##0', CHtml::encode($this->reportGrandTotal($expenseSummary->dataProvider))));


        $counter++;

        for ($col = 'A'; $col !== 'G'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Pengeluaran Kas / Bank.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}