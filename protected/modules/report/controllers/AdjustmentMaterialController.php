<?php

class AdjustmentMaterialController extends Controller {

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
        $adjustmentMaterialHeader = Search::bind(new AdjustmentMaterialHeader('search'), isset($_GET['AdjustmentMaterialHeader']) ? $_GET['AdjustmentMaterialHeader'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $adjustmentMaterialSummary = new AdjustmentMaterialSummary($adjustmentMaterialHeader->search());
        $adjustmentMaterialSummary->setupLoading();
        $adjustmentMaterialSummary->setupPaging($pageSize, $currentPage);
        $adjustmentMaterialSummary->setupSorting();
        $adjustmentMaterialSummary->setupFilter($startDate, $endDate);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($adjustmentMaterialSummary, $startDate, $endDate);
        }


        $this->render('summary', array(
            'adjustmentMaterialHeader' => $adjustmentMaterialHeader,
            'adjustmentMaterialSummary' => $adjustmentMaterialSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

    protected function reportGrandTotalQuantity($dataProvider) {
        $grandTotalQuantity = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotalQuantity += $data->totalQuantity;

        return $grandTotalQuantity;
    }

    protected function reportGrandTotalWeight($dataProvider) {
        $grandTotalWeight = 0.00;

        foreach ($dataProvider->data as $data)
            $grandTotalWeight += $data->totalWeight;

        return $grandTotalWeight;
    }

    protected function saveToExcel($adjustmentMaterialSummary, $startDate, $endDate) {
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

        $worksheet->mergeCells('A1:I1');
        $worksheet->mergeCells('A2:I2');
        $worksheet->mergeCells('A3:I3');
        $worksheet->getStyle('A1:I3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:I3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Penyesuaian Bahan Baku');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->mergeCells('A4:I4');
    
        $worksheet->getStyle("A6:I6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:I6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:I6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Penyesuaian #');
        $worksheet->setCellValue('C6', 'Tanggal');
        $worksheet->setCellValue('D6', 'Gudang');
        $worksheet->setCellValue('E6', 'Catatan');
        $worksheet->setCellValue('F6', 'Nama Produk');
        $worksheet->setCellValue('G6', 'Sekarang');
        $worksheet->setCellValue('H6', 'Penyesuaian');
        $worksheet->setCellValue('I6', 'Perbedaan');
        //$worksheet->setCellValue('J6', 'Ukuran');

        $counter = 7;
        $number = 1;

        foreach ($adjustmentMaterialSummary->dataProvider->data as $header) {
    
                foreach ($header->adjustmentMaterialDetails as $detail) {
                        $worksheet->setCellValue("A{$counter}", $number);
                        $number++;
                        $worksheet->setCellValue("B{$counter}", CHtml::encode($header->getCodeNumber(AdjustmentMaterialHeader::CN_CONSTANT)));
                        $worksheet->setCellValue("C{$counter}", CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))));
                        $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($header, 'warehouse.name')));
                        $worksheet->setCellValue("E{$counter}", CHtml::encode(CHtml::value($header, 'note')));
                        $worksheet->setCellValue("F{$counter}", CHtml::encode(CHtml::value($detail, 'product.name')));
                        $worksheet->setCellValue("G{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight_current'))));
                        $worksheet->setCellValue("H{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight_adjustment'))));
                        $worksheet->setCellValue("I{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'getWeightDifference'))));


                        $counter++;

            }
            
        }

        /*$worksheet->getStyle("A{$counter}:I{$counter}")->getFont()->setBold(true);

        $worksheet->getStyle("A{$counter}:I{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("H{$counter}:I{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $worksheet->setCellValue("H{$counter}", 'Total');
        //$worksheet->setCellValue("I{$counter}", Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode($this->reportGrandTotalQuantity($productionRequestSummary->dataProvider))));
        //$worksheet->setCellValue("I{$counter}", Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode($this->reportGrandTotalWeight($productionRequestSummary->dataProvider))));*/
       
        $counter++;

        for ($col = 'A'; $col !== 'M'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Penyesuaian Bahan Baku.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}