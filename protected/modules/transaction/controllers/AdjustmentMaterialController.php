<?php

class AdjustmentMaterialController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' 
            || $filterChain->action->id === 'create' 
            || $filterChain->action->id === 'admin'
        ) {
            if (!(Yii::app()->user->checkAccess('adjustmentMaterialCreate')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $adjustment = $this->instantiate(null);
        $adjustment->header->admin_id = Yii::app()->user->id;
        $adjustment->generateCodeNumber(date('m'), date('y'));

        $productId = isset($_GET['ProductId']) ? $_GET['ProductId'] : '';

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $productDataProvider = $product->search();

        $products = Product::model()->findAll();

        if (isset($_POST['Submit'])) {
            $this->loadState($adjustment);

            if ($adjustment->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $adjustment->header->id));
        }

        $this->render('create', array(
            'adjustment' => $adjustment,
            'productDataProvider' => $productDataProvider,
            'productId' => $productId,
            'products' => $products
        ));
    }

    public function actionView($id) {
        $adjustment = $this->loadModel($id);

        $this->render('view', array(
            'adjustment' => $adjustment,
        ));
    }

    public function actionAdmin() {
        $adjustment = Search::bind(new AdjustmentMaterialHeader('search'), isset($_GET['AdjustmentMaterialHeader']) ? $_GET['AdjustmentMaterialHeader'] : array());

        $dataProvider = $adjustment->resetScope()->search();
        $dataProvider->criteria->with = array(
            'warehouse:resetScope'
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $this->render('admin', array(
            'adjustment' => $adjustment,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $adjustment = $this->instantiate($id);

            $this->loadState($adjustment);

            if (isset($_POST['ProductId']))
                $adjustment->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'adjustment' => $adjustment,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $adjustment = $this->instantiate($id);

            $this->loadState($adjustment);

            $adjustment->removeProductAt($index);

            $this->renderPartial('_detail', array(
                'adjustment' => $adjustment,
            ));
        }
    }

    public function actionAjaxHtmlUpdateAllProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $adjustment = $this->instantiate($id);

            $this->loadState($adjustment);

            $adjustment->updateProducts();

            $this->renderPartial('_detail', array(
                'adjustment' => $adjustment,
            ));
        }
    }

    public function actionAjaxJsonDifference($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $adjustment = $this->instantiate($id);

            $this->loadState($adjustment);

            $quantityDifference = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $adjustment->details[$index]->getQuantityDifference($_POST['AdjustmentMaterialHeader']['warehouse_id'])));

            echo CJSON::encode(array(
                'quantityDifference' => $quantityDifference,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $adjustment = new AdjustmentMaterial(new AdjustmentMaterialHeader(), array());
        else {
            $adjustmentHeader = $this->loadModel($id);
            $adjustment = new AdjustmentMaterial($adjustmentHeader, $adjustmentHeader->adjustmentMaterialDetails);
        }

        return $adjustment;
    }

    public function loadModel($id) {
        $model = AdjustmentMaterialHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$adjustment) {
        if (isset($_POST['AdjustmentMaterialHeader']))
            $adjustment->header->attributes = $_POST['AdjustmentMaterialHeader'];

        if (isset($_POST['AdjustmentMaterialDetail'])) {
            foreach ($_POST['AdjustmentMaterialDetail'] as $item) {
                $detail = new AdjustmentMaterialDetail();
                $detail->attributes = $item;
                $adjustment->details[] = $detail;
            }
        }
    }

}