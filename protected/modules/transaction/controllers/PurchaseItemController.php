<?php

class PurchaseItemController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('purchaseItemCreate')))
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
        $purchaseItem = $this->instantiate(null);
        $purchaseItem->generateCodeNumber(date('m'), date('y'));
        $purchaseItem->header->admin_id = Yii::app()->user->id;
        $item = Search::bind(new Item, isset($_GET['Item']) ? $_GET['Item'] : '');
        $itemDataProvider = $item->search();

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseItem);
            if ($purchaseItem->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchaseItem->header->id));
        }

        $this->render('create', array(
            'purchaseItem' => $purchaseItem,
            'supplier' => $supplier,
            'item' => $item,
            'itemDataProvider' => $itemDataProvider
        ));
    }

    public function actionUpdate($id) {
        $purchaseItem = $this->instantiate($id);

//		if (isset($purchaseItem->header->receiveHeaders[0]))							//if used as reference, prevent update
//		{
//			Yii::app()->user->setFlash('message', 'Update Not Allowed');
//			$this->redirect(array('admin'));
//		}
//		else
//		{
        $item = Search::bind(new Item('search'), isset($_GET['Item']) ? $_GET['Item'] : array());
        $itemDataProvider = $item->search();

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseItem);
            if ($purchaseItem->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchaseItem->header->id));
        }

        $this->render('update', array(
            'purchaseItem' => $purchaseItem,
            'supplier' => $supplier,
            'item' => $item,
            'itemDataProvider' => $itemDataProvider
        ));
//		}
    }

    public function actionView($id) {
        $purchaseItem = $this->loadModel($id);

        $supplier = $purchaseItem->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_header_id', $purchaseItem->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('PurchaseDetailItem', array(
                    'criteria' => $criteria,
                ));


        $this->render('view', array(
            'purchaseItem' => $purchaseItem,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->render('memo', array(
            'purchaseItem' => $this->loadModel($id)
        ));
    }

    public function actionAdmin() {
        $purchaseItem = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $dataProvider = $purchaseItem->resetScope()->search();
        $dataProvider->criteria->with = array(
            'supplier:resetScope',
        );
        $dataProvider->criteria->addCondition('
			t.id IN (
				SELECT purchaseDetailItems.purchase_header_id
				FROM ' . PurchaseDetailItem::model()->tableName() . ' purchaseDetailItems
				WHERE purchaseDetailItems.is_inactive = 0
			)
		');

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $supplierCompany = (isset($_GET['PurchaseHeader']['supplierCompany'])) ? $_GET['PurchaseHeader']['supplierCompany'] : '';
        if (!empty($supplierCompany)) {
            $dataProvider->criteria->with = array('supplier:resetScope');
            $dataProvider->criteria->compare('supplier.id', $supplierCompany);
        }


        $dataProvider->sort->attributes = array(
            'cn_ordinal' => 't.id',
            'date' => 't.date',
            'amount' => 'amount',
            'supplierCompany' => 'supplier.company'
        );

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'purchaseItem' => $purchaseItem,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseItem = $this->instantiate($id);
            $this->loadState($purchaseItem);

            if (isset($_POST['ItemId']))
                $purchaseItem->addDetail($_POST['ItemId']);

            $this->renderPartial('_detail', array(
                'purchaseItem' => $purchaseItem,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseItem = $this->instantiate($id);
            $this->loadState($purchaseItem);

            $purchaseItem->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'purchaseItem' => $purchaseItem,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index = -1) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseItem = $this->instantiate($id);
            $this->loadState($purchaseItem);

            $object = array(
                'totalQuantity' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseItem->getTotalQuantity())),
                'subTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseItem->getSubTotal())),
                'grandTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseItem->getGrandTotal()))
            );

            if ($index > -1) {
                $object['total'] = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseItem->details[$index]->getTotal()));
            }

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonSupplier($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $supplierId = (isset($_POST['PurchaseHeader']['supplier_id'])) ? $_POST['PurchaseHeader']['supplier_id'] : '';

            $supplier = Supplier::model()->findByPk($supplierId);

            $object = array(
                'supplier_id' => CHtml::value($supplier, 'id'),
                'supplier_name' => CHtml::value($supplier, 'name'),
                'supplier_company' => CHtml::value($supplier, 'company'),
                'supplier_address' => CHtml::value($supplier, 'address'),
            );
            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $purchaseItem = new PurchaseItemComponent(new PurchaseHeader, array());
        } else {
            $purchaseHeader = $this->loadModel($id);
            $purchaseItem = new PurchaseItemComponent($purchaseHeader, $purchaseHeader->purchaseDetailItems);
        }

        return $purchaseItem;
    }

    public function loadModel($id) {
        $model = PurchaseHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($purchaseItem) {
        if (isset($_POST['PurchaseHeader'])) {
            $purchaseItem->header->attributes = $_POST['PurchaseHeader'];
        }
        if (isset($_POST['PurchaseDetailItem'])) {
            foreach ($_POST['PurchaseDetailItem'] as $i => $item) {
                if (isset($purchaseItem->details[$i]))
                    $purchaseItem->details[$i]->attributes = $item;
                else {
                    $detail = new PurchaseDetailItem();
                    $detail->attributes = $item;
                    $purchaseItem->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseDetailItem']) < count($purchaseItem->details))
                array_splice($purchaseItem->details, $i + 1);
        }
        else
            $purchaseItem->details = array();
    }

}

?>
