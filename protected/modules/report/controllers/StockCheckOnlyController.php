<?php

class StockCheckOnlyController extends Controller {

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
        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : '');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $productCategoryId = (isset($_GET['ProductCategoryId'])) ? $_GET['ProductCategoryId'] : '';
        $productName = (isset($_GET['ProductName'])) ? $_GET['ProductName'] : '';
        $size = (isset($_GET['Size'])) ? $_GET['Size'] : '';
        $brandId = (isset($_GET['BrandId'])) ? $_GET['BrandId'] : '';
        $productId = (isset($_GET['ProductId'])) ? $_GET['ProductId'] : '';

        $stockCheckSummary = new StockCheckSummary($product->search());
        $stockCheckSummary->setupPaging($pageSize, $currentPage);
        $stockCheckSummary->setupSorting($pageSize, $currentPage);

        $filters = array(
            'productCategoryId' => $productCategoryId,
            'productName' => $productName,
            'size' => $size,
            'brandId' => $brandId,
        );
        $stockCheckSummary->setupFilter($filters);

        if (isset($_POST['SaveToExcel'])) {
            $this->saveToExcel($stockCheckSummary);
        }


        $this->render('summary', array(
            'product' => $product,
            'stockCheckSummary' => $stockCheckSummary,
            'currentSort' => $currentSort,
            'productCategoryId' => $productCategoryId,
            'productName' => $productName,
            'size' => $size,
            'brandId' => $brandId,
        ));
    }

    public function actionAjaxJsonProduct() {
        if (Yii::app()->request->isAjaxRequest) {
            $productId = (isset($_POST['ProductId'])) ? $_POST['ProductId'] : '';

            $product = Product::model()->findByPk($productId);

            $object = array(
                'product_name' => CHtml::value($product, 'name'),
                'product_size' => CHtml::value($product, 'size'),
                'product_brand' => CHtml::value($product, 'brand.name'),
                'product_category' => CHtml::value($product, 'productCategory.name'),
            );
            echo CJSON::encode($object);
        }
    }

    protected function saveToExcel($stockCheckSummary) {
        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Waringin');
        $documentProperties->setTitle('Laporan Stok Barang');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Laporan Stok Barang');

        $worksheet->mergeCells('A1:E1');
        $worksheet->mergeCells('A2:E2');
        $worksheet->mergeCells('A3:E3');
        $worksheet->getStyle('A1:E3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:E3')->getFont()->setBold(true);
        $worksheet->setCellValue('A1', 'Waringin Plastindo Jaya');
        $worksheet->setCellValue('A2', 'Laporan Stok Barang');
        $worksheet->mergeCells('A4:E4');
    
        $worksheet->getStyle("A6:E6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:E6")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->getStyle('A6:E6')->getFont()->setBold(true);
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Product');
        $worksheet->setCellValue('C6', 'Satuan');
        $worksheet->setCellValue('D6', 'Category');
        $worksheet->setCellValue('E6', 'Stock');

        $counter = 7;
        $number = 1;

        foreach ($stockCheckSummary->dataProvider->data as $product) {
            $worksheet->setCellValue("A{$counter}", $number);
            $number++;
            $worksheet->setCellValue("B{$counter}", CHtml::encode(CHtml::value($product, 'name')));
            $worksheet->setCellValue("C{$counter}", CHtml::encode(CHtml::value($product, 'unit.name')));
            $worksheet->setCellValue("D{$counter}", CHtml::encode(CHtml::value($product, 'productCategory.name')));
            $worksheet->setCellValue("E{$counter}", CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($product, 'inventoryStockMaterial'))));

            $counter++;

        }

        $counter++;

        for ($col = 'A'; $col !== 'E'; $col++) {
            $objPHPExcel->getActiveSheet()
                    ->getColumnDimension($col)
                    ->setAutoSize(true);
        }

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment;filename="Laporan Stok Barang.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}
