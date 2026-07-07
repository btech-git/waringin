<?php

class ReceiveItemController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('receiveItemCreate')))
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
        $receiveItem = $this->instantiate(null);
        $receiveItem->generateCodeNumber(date('m'), date('y'));
        $receiveItem->header->admin_id = Yii::app()->user->id;

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $purchaseHeaderDataProvider = $purchaseHeader->searchByReceive(FALSE);
        $purchaseHeaderDataProvider->criteria->with = array(
            'supplier',
        );
        //select only purchase header with purchase detail item
        $purchaseHeaderDataProvider->criteria->addCondition('
			t.id IN (
				SELECT purchaseDetailItems.purchase_header_id
				FROM ' . PurchaseDetailItem::model()->tableName() . ' purchaseDetailItems
				WHERE purchaseDetailItems.is_inactive = 0
			)
		');

        $purchaseHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $purchaseHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $purchaseHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($receiveItem);
            if ($receiveItem->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $receiveItem->header->id));
        }

        $this->render('create', array(
            'receiveItem' => $receiveItem,
            'purchaseHeader' => $purchaseHeader,
            'purchaseHeaderDataProvider' => $purchaseHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionView($id) {
        $receiveItem = $this->loadModel($id);

        $supplier = $receiveItem->purchaseHeader->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('receive_header_id', $receiveItem->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('ReceiveDetailItem', array(
                    'criteria' => $criteria,
                ));


        $this->render('view', array(
            'receiveItem' => $receiveItem,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $receiveItem = $this->instantiate($id);

        if (isset($_POST['purchase_header_id']))         //to prevent header id loss when details saving are failed, but the header is successfully saved. Example: all zero quantity details saving
            $delivery->header->sale_header_id = $_POST['sale_header_id'];

        if (isset($_POST['Submit'])) {
            $this->loadState($receiveItem);
            if ($receiveItem->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $receiveItem->header->id));
        }

        $this->render('update', array(
            'receiveItem' => $receiveItem
        ));
    }

    public function actionAdmin() {
        $receiveItem = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $purchase = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $purchaseCnOrdinal = isset($_GET['PurchaseCnOrdinal']) ? $_GET['PurchaseCnOrdinal'] : '';
        $purchaseCnMonth = isset($_GET['PurchaseCnMonth']) ? $_GET['PurchaseCnMonth'] : '';
        $purchaseCnYear = isset($_GET['PurchaseCnYear']) ? $_GET['PurchaseCnYear'] : '';

        $dataProvider = $receiveItem->resetScope()->search();
        //$dataProvider = ReceiveHeader::searchByPurchaseOrder($receiveItem, $purchase);
        //select only receive header which has receive detail item
        $dataProvider->criteria->addCondition('
			t.id IN (
				SELECT receiveDetailItems.receive_header_id
				FROM ' . ReceiveDetailItem::model()->tableName() . ' receiveDetailItems
				WHERE receiveDetailItems.is_inactive = 0
			)
		');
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
            'receiveItem' => $receiveItem,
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
            $receiveItem = $this->instantiate($id);
            $this->loadState($receiveItem);

            $purchaseHeader = PurchaseHeader::model()->findByPk($_POST['ReceiveHeader']['purchase_header_id']);

            $object = array(
                'purchase_header_code_number' => ($purchaseHeader === null) ? '' : $purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_ITEM),
                'purchase_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseHeader, 'date')))),
                'supplier_company' => $purchaseHeader->supplier->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receiveItem = $this->instantiate($id);
            $this->loadState($receiveItem);

            if (isset($_POST['ReceiveHeader']['purchase_header_id']))
                $receiveItem->addDetail($_POST['ReceiveHeader']['purchase_header_id']);

            $this->renderPartial('_detail', array(
                'receiveItem' => $receiveItem,
            ));
        }
    }

    public function actionAjaxJsonTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receiveItem = $this->instantiate($id);
            $this->loadState($receiveItem);

            $object = array(
                'total' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($receiveItem, 'total')))
            );

            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $receiveItem = new ReceiveItemComponent(new ReceiveHeader(), array());
        else {
            $receiveItemHeader = $this->loadModel($id);
            $receiveItem = new ReceiveItemComponent($receiveItemHeader, $receiveItemHeader->receiveDetailItems);
        }

        return $receiveItem;
    }

    public function loadModel($id) {
        $model = ReceiveHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$receiveItem) {
        if (isset($_POST['ReceiveHeader'])) {
            $receiveItem->header->attributes = $_POST['ReceiveHeader'];
        }

        if (isset($_POST['ReceiveDetailItem'])) {
            foreach ($_POST['ReceiveDetailItem'] as $i => $item) {
                if (isset($receiveItem->details[$i]))
                    $receiveItem->details[$i]->attributes = $item;
                else {
                    $detail = new ReceiveDetailItem();
                    $detail->attributes = $item;
                    $receiveItem->details[] = $detail;
                }
            }
            if (count($_POST['ReceiveDetailItem']) < count($receiveItem->details))
                array_splice($receiveItem->details, $i + 1);
        }
        else
            $receiveItem->details = array();
    }

}

?>
