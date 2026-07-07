<?php

class AdjustmentFinishedGoodsController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('adjustmentFinishedGoodsCreate')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $adjustment = $this->instantiate(null);
        $adjustment->header->admin_id = Yii::app()->user->id;
        $adjustment->generateCodeNumber(date('m'), date('y'));

        $itemId = isset($_GET['ItemId']) ? $_GET['ItemId'] : '';

        $item = Search::bind(new Item('search'), isset($_GET['Item']) ? $_GET['Item'] : array());
        $itemDataProvider = $item->search();

        $items = Item::model()->findAll();

        if (isset($_POST['Submit'])) {
            $this->loadState($adjustment);

            if ($adjustment->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $adjustment->header->id));
        }

        $this->render('create', array(
            'adjustment' => $adjustment,
            'itemDataProvider' => $itemDataProvider,
            'itemId' => $itemId,
            'items' => $items
        ));
    }

    public function actionView($id) {
        $adjustment = $this->loadModel($id);

        $this->render('view', array(
            'adjustment' => $adjustment,
        ));
    }

    public function actionAdmin() {
        $adjustment = Search::bind(new AdjustmentFinishedGoodsHeader('search'), isset($_GET['AdjustmentFinishedGoodsHeader']) ? $_GET['AdjustmentFinishedGoodsHeader'] : array());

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

    public function actionAjaxHtmlAddItem($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $adjustment = $this->instantiate($id);

            $this->loadState($adjustment);

            if (isset($_POST['ItemId']))
                $adjustment->addDetail($_POST['ItemId']);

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

            $quantityDifference = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $adjustment->details[$index]->getQuantityDifference($_POST['AdjustmentFinishedGoodsHeader']['warehouse_id'])));

            echo CJSON::encode(array(
                'quantityDifference' => $quantityDifference,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $adjustment = new AdjustmentFinishedGoods(new AdjustmentFinishedGoodsHeader(), array());
        else {
            $adjustmentHeader = $this->loadModel($id);
            $adjustment = new AdjustmentFinishedGoods($adjustmentHeader, $adjustmentHeader->adjustmentFinishedGoodsDetails);
        }

        return $adjustment;
    }

    public function loadModel($id) {
        $model = AdjustmentFinishedGoodsHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$adjustment) {
        if (isset($_POST['AdjustmentFinishedGoodsHeader']))
            $adjustment->header->attributes = $_POST['AdjustmentFinishedGoodsHeader'];

        if (isset($_POST['AdjustmentFinishedGoodsDetail'])) {
            foreach ($_POST['AdjustmentFinishedGoodsDetail'] as $item) {
                $detail = new AdjustmentFinishedGoodsDetail();
                $detail->attributes = $item;
                $adjustment->details[] = $detail;
            }
        }
    }

}