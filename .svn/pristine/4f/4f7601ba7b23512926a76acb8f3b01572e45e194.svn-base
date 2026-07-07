<?php

class PurchaseController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('purchaseCreate')))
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
        $purchase = $this->instantiate(null);
        $purchase->generateCodeNumber(date('m'), date('y'));
        $purchase->header->admin_id = Yii::app()->user->id;
        $purchase->addDetails();

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

        if (isset($_POST['Submit'])) {
            $this->loadState($purchase);
            if ($purchase->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchase->header->id));
        }

        $this->render('create', array(
            'purchase' => $purchase,
            'supplier' => $supplier,
        ));
    }

    public function actionUpdate($id) {
        $purchase = $this->instantiate($id);

        $productsCategory = ProductCategory::model()->findAll();

        $productCategory = Search::bind(new ProductCategory('search'), isset($_GET['ProductCategory']) ? $_GET['ProductCategory'] : array());
        $productCategoryDataProvider = $productCategory->search();

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());

        if (isset($_POST['Submit'])) {
            $this->loadState($purchase);
            if ($purchase->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchase->header->id));
        }

        $this->render('update', array(
            'purchase' => $purchase,
            'supplier' => $supplier,
            'productsCategory' => $productsCategory,
            'productCategory' => $productCategory,
            'productCategoryDataProvider' => $productCategoryDataProvider,
        ));
//		}
    }

    public function actionView($id) {
        $purchase = $this->loadModel($id);
        $supplier = $purchase->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_header_id', $purchase->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('PurchaseDetail', array(
            'criteria' => $criteria,
        ));

        $this->render('view', array(
            'purchase' => $purchase,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->render('memo', array(
            'purchase' => $this->loadModel($id)
        ));
    }

    public function actionAdmin() {
        $purchase = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $dataProvider = $purchase->resetScope()->searchPurchase();
        $dataProvider->criteria->with = array('supplier:resetScope');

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
            'purchase' => $purchase,
            'dataProvider' => $dataProvider,
        ));
    }
    
    public function actionAjaxJsonTotalWeight($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchase = $this->instantiate($id);
            $this->loadState($purchase);

            $object = array(
                'totalWeight' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->getTotalWeight()))
            );

            echo CJSON::encode($object);
        }
    }
//
//    //ajax for calculating grand total after adding some costs and downpayment
//    public function actionAjaxJsonTotal2($id) {
//        if (Yii::app()->request->isAjaxRequest) {
//            $purchase = $this->instantiate($id);
//            $this->loadState($purchase);
//
//            $object = array(
//                'grandTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchase->getGrandTotal())),
//            );
//
//            echo CJSON::encode($object);
//        }
//    }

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
    
    public function actionAjaxHtmlUpdateAllUnitPrice($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchase = $this->instantiate($id);
            

            $this->loadState($purchase);

            $purchase->updateUnitPrices();

            $this->renderPartial('_detail', array(
                'purchase' => $purchase,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $purchase = new Purchase(new PurchaseHeader(), array());
        } else {
            $purchaseHeader = $this->loadModel($id);
            $purchase = new Purchase($purchaseHeader, $purchaseHeader->purchaseDetails);
        }

        return $purchase;
    }

    public function loadModel($id) {
        $model = PurchaseHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($purchase) {
        if (isset($_POST['PurchaseHeader'])) {
            $purchase->header->attributes = $_POST['PurchaseHeader'];
        }
        if (isset($_POST['PurchaseDetail'])) {
            foreach ($_POST['PurchaseDetail'] as $i => $item) {
                if (isset($purchase->details[$i]))
                    $purchase->details[$i]->attributes = $item;
                else {
                    $detail = new PurchaseDetail();
                    $detail->attributes = $item;
                    $purchase->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseDetail']) < count($purchase->details))
                array_splice($purchase->details, $i + 1);
        }
        else
            $purchase->details = array();
    }

}