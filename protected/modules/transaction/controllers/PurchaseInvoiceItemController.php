<?php

class PurchaseInvoiceItemController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' 
            || $filterChain->action->id === 'create' 
            || $filterChain->action->id === 'admin'
            || $filterChain->action->id === 'memo'
        ) {
            if (!(Yii::app()->user->checkAccess('purchaseInvoiceItemCreate')))
                $this->redirect(array('/site/login'));
        }

        if ($filterChain->action->id === 'update'
            || $filterChain->action->id === 'delete' 
        ) {
            if (!(Yii::app()->user->checkAccess('administrator')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $purchaseInvoiceItem = $this->instantiate(null);
        $purchaseInvoiceItem->generateCodeNumber(date('m'), date('y'));
        $purchaseInvoiceItem->header->admin_id = Yii::app()->user->id;

        $receiveHeader = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());
        $receiveHeaderDataProvider = $receiveHeader->searchForPurchaseInvoiceItem();

        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseInvoiceItem);
            if ($purchaseInvoiceItem->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchaseInvoiceItem->header->id));
        }

        $this->render('create', array(
            'purchaseInvoiceItem' => $purchaseInvoiceItem,
            'receiveHeader' => $receiveHeader,
            'receiveHeaderDataProvider' => $receiveHeaderDataProvider
        ));
    }

    public function actionUpdate($id) {
        $purchaseInvoiceItem = $this->instantiate($id);

        $receiveHeader = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());
        $receiveHeaderDataProvider = $receiveHeader->searchForPurchaseInvoiceItem();

        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseInvoiceItem);
            if ($purchaseInvoiceItem->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchaseInvoiceItem->header->id));
        }

        $this->render('update', array(
            'purchaseInvoiceItem' => $purchaseInvoiceItem,
            'receiveHeader' => $receiveHeader,
            'receiveHeaderDataProvider' => $receiveHeaderDataProvider
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $purchaseInvoiceItem = $this->loadModel($id);
            if ($purchaseInvoiceItem !== null) {
                $purchaseInvoiceItem->is_inactive = ActiveRecord::INACTIVE;
                $purchaseInvoiceItem->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionView($id) {
        $purchaseInvoiceItem = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('t.receive_header_id', $purchaseInvoiceItem->receive_header_id);
        $detailsDataProvider = new CActiveDataProvider('ReceiveDetailItem', array(
                    'criteria' => $criteria,
                ));

        $this->render('view', array(
            'purchaseInvoiceItem' => $purchaseInvoiceItem,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $purchaseInvoiceItem = $this->loadModel($id);

        $this->render('memo', array(
            'purchaseInvoiceItem' => $purchaseInvoiceItem
        ));
    }

    public function actionAdmin() {
        $purchaseInvoiceItem = Search::bind(new PurchaseInvoiceItem('search'), isset($_GET['PurchaseInvoiceItem']) ? $_GET['PurchaseInvoiceItem'] : array());

        $dataProvider = $purchaseInvoiceItem->search();
        $dataProvider->criteria->condition = 't.is_inactive = 0';
        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $this->render('admin', array(
            'purchaseInvoiceItem' => $purchaseInvoiceItem,
            'dataProvider' => $dataProvider
        ));
    }

    public function actionAjaxJsonReceive($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoiceItem = $this->instantiate($id);
            $this->loadState($purchaseInvoiceItem);

            $receiveHeader = ReceiveHeader::model()->findByPk($_POST['PurchaseInvoiceItem']['receive_header_id']);

            $object = array(
                'receiveHeaderCodeNumber' => ($receiveHeader === null) ? '' : $receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM),
                'receiveHeaderDate' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($receiveHeader, 'date')))),
                'receiveHeaderNote' => CHtml::encode(CHtml::value($receiveHeader, 'note'))
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlShowReceive($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoiceItem = $this->instantiate($id);
            $this->loadState($purchaseInvoiceItem);

            if (isset($_POST['PurchaseInvoiceItem']['receive_header_id'])) {
                $purchaseInvoiceItem->header->receive_header_id = $_POST['PurchaseInvoiceItem']['receive_header_id'];
                $receiveHeader = ReceiveHeader::model()->findByPk($_POST['PurchaseInvoiceItem']['receive_header_id']);
                $purchaseInvoiceItem->header->downpayment_1 = $receiveHeader->purchaseHeader->downpayment_1;
            }

            $this->renderPartial('_detail', array(
                'purchaseInvoiceItem' => $purchaseInvoiceItem,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $purchaseInvoiceItem = new PurchaseInvoiceItemComponent(new PurchaseInvoiceItem);
        else
            $purchaseInvoiceItem = new PurchaseInvoiceItemComponent($this->loadModel($id));

        return $purchaseInvoiceItem;
    }

    public function loadModel($id) {
        $model = PurchaseInvoiceItem::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$purchaseInvoiceItem) {
        if (isset($_POST['PurchaseInvoiceItem'])) {
            $purchaseInvoiceItem->header->attributes = $_POST['PurchaseInvoiceItem'];
        }
    }

}
