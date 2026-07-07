<?php

class ReceiveController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('receiveCreate')))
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
        $receive = $this->instantiate(null);
        $receive->addDetail();
        $receive->generateCodeNumber(date('m'), date('y'));
        $receive->header->admin_id = Yii::app()->user->id;

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseHeaderDataProvider = $purchaseHeader->searchByReceive();
        $purchaseHeaderDataProvider->criteria->with = array(
            'supplier',
        );

        $purchaseHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $purchaseHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $purchaseHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($receive);
            if ($receive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $receive->header->id));
        }

        $this->render('create', array(
            'receive' => $receive,
            'purchaseHeader' => $purchaseHeader,
            'purchaseHeaderDataProvider' => $purchaseHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionView($id) {
        $receive = $this->loadModel($id);

        $supplier = $receive->purchaseHeader->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('receive_header_id', $receive->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('ReceiveDetail', array(
                    'criteria' => $criteria,
                ));


        $this->render('view', array(
            'receive' => $receive,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $receive = $this->instantiate($id);

        if (isset($_POST['purchase_header_id']))         //to prevent header id loss when details saving are failed, but the header is successfully saved. Example: all zero quantity details saving
            $delivery->header->sale_header_id = $_POST['sale_header_id'];

        if (isset($_POST['Submit'])) {
            $this->loadState($receive);
            if ($receive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $receive->header->id));
        }

        $this->render('update', array(
            'receive' => $receive
        ));
    }

    public function actionAdmin() {
        $receive = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $purchase = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $purchaseCnOrdinal = isset($_GET['PurchaseCnOrdinal']) ? $_GET['PurchaseCnOrdinal'] : '';
        $purchaseCnMonth = isset($_GET['PurchaseCnMonth']) ? $_GET['PurchaseCnMonth'] : '';
        $purchaseCnYear = isset($_GET['PurchaseCnYear']) ? $_GET['PurchaseCnYear'] : '';

        $dataProvider = $receive->resetScope()->searchReceive();
        //$dataProvider = ReceiveHeader::searchByPurchaseOrder($receive, $purchase);

        $dataProvider->criteria->with = array(
            'purchaseHeader:resetScope' => array(
                'with' => array(
                    'supplier:resetScope',
                ),
            ),
        );

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'purchaseHeaderId' => 'purchaseHeader.id',
            'supplierCompanyName' => 'supplier.company',
        );

        $dataProvider->criteria->compare('purchaseHeader.cn_ordinal', $purchaseCnOrdinal);
        $dataProvider->criteria->compare('purchaseHeader.cn_month', $purchaseCnMonth);
        $dataProvider->criteria->compare('purchaseHeader.cn_year', $purchaseCnYear);
        $dataProvider->criteria->addCondition("supplier.company LIKE :company");
        $dataProvider->criteria->params[':company'] = "%{$supplierCompany}%";


        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'receive' => $receive,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
            'purchase' => $purchase,
            'purchaseCnOrdinal' => $purchaseCnOrdinal,
            'purchaseCnMonth' => $purchaseCnMonth,
            'purchaseCnYear' => $purchaseCnYear,
        ));
    }

    public function actionAjaxJsonPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            $purchaseHeader = PurchaseHeader::model()->findByPk($_POST['ReceiveHeader']['purchase_header_id']);

            $object = array(
                'purchase_header_code_number' => ($purchaseHeader === null) ? '' : $purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT),
                'purchase_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseHeader, 'date')))),
                'supplier_company' => $purchaseHeader->supplier->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlShowPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            if (isset($_POST['ReceiveHeader']['purchase_header_id']))
                $receive->addDetailByPurchase($_POST['ReceiveHeader']['purchase_header_id']);

            $this->renderPartial('_detail', array(
                'receive' => $receive,
            ));
        }
    }

    public function actionAjaxJsonTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);
            $this->loadState($receive);

            $object = array(
                'total' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($receive, 'total')))
            );

            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $receive = new Receive(new ReceiveHeader(), array());
        else {
            $receiveHeader = $this->loadModel($id);
            $receive = new Receive($receiveHeader, $receiveHeader->receiveDetails);
        }

        return $receive;
    }

    public function loadModel($id) {
        $model = ReceiveHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$receive) {
        if (isset($_POST['ReceiveHeader'])) {
            $receive->header->attributes = $_POST['ReceiveHeader'];
        }

        if (isset($_POST['ReceiveDetail'])) {
            foreach ($_POST['ReceiveDetail'] as $i => $item) {
                if (isset($receive->details[$i]))
                    $receive->details[$i]->attributes = $item;
                else {
                    $detail = new ReceiveDetail();
                    $detail->attributes = $item;
                    $receive->details[] = $detail;
                }
            }
            if (count($_POST['ReceiveDetail']) < count($receive->details))
                array_splice($receive->details, $i + 1);
        }
        else
            $receive->details = array();
    }

}

?>
