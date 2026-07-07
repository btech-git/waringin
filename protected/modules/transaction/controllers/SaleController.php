<?php

class SaleController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('saleCreate')))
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
        $sale = $this->instantiate(null);
        $sale->generateCodeNumber(date('m'), date('y'));
        $sale->header->admin_id = Yii::app()->user->id;

        $item = Search::bind(new Item, isset($_GET['Item']) ? $_GET['Item'] : '');
        $itemDataProvider = $item->search();

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        if (isset($_POST['Submit'])) {
            $this->loadState($sale);
            if ($sale->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $sale->header->id));
        }

        $this->render('create', array(
            'sale' => $sale,
            'customer' => $customer,
            'item' => $item,
            'itemDataProvider' => $itemDataProvider
        ));
    }

    public function actionUpdate($id) {
        $sale = $this->instantiate($id);

        $item = Search::bind(new Item('search'), isset($_GET['Item']) ? $_GET['Item'] : array());
        $itemDataProvider = $item->search();

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());

        if (isset($_POST['Submit'])) {
            $this->loadState($sale);
            if ($sale->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $sale->header->id));
        }

        $this->render('update', array(
            'sale' => $sale,
            'customer' => $customer,
            'item' => $item,
            'itemDataProvider' => $itemDataProvider
        ));
    }

    public function actionView($id) {
        $sale = $this->loadModel($id);

        $customer = $sale->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_header_id', $sale->id);
        $criteria->compare('t.is_inactive', 0);

        $detailsDataProvider = new CActiveDataProvider('SaleDetail', array(
                    'criteria' => $criteria,
                ));


        $this->render('view', array(
            'sale' => $sale,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->render('memo', array(
            'sale' => $this->loadModel($id)
        ));
    }

    public function actionAdmin() {
        $sale = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());

        $dataProvider = $sale->resetScope()->search();
        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );


        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }


        $dataProvider->sort->attributes = array(
            'cn_ordinal' => 't.id',
            'date' => 't.date',
        );

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'sale' => $sale,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);
            $this->loadState($sale);

            $itemId = isset($_POST['ItemId']) ? $_POST['ItemId'] : '';
            $sale->addDetail($itemId);

            $this->renderPartial('_detail', array(
                'sale' => $sale
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);
            $this->loadState($sale);

            $sale->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'sale' => $sale,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);
            $this->loadState($sale);

            $object = array(
                'total' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($sale->details[$index], 'total'))),
//                'totalWeight' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($sale->details[$index], 'totalWeight'))),
                'subTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getSubTotal())),
                'grandTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getGrandTotal()))
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotalBottom($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $sale = $this->instantiate($id);
            $this->loadState($sale);

            $discountAmount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getDiscountAmount()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getCalculatedTax()));
            $grandTotal = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->getGrandTotal()));

            echo CJSON::encode(array(
                'discountAmount' => $discountAmount,
                'taxValue' => $taxValue,
                'grandTotal' => $grandTotal
            ));
        }
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['SaleHeader']['customer_id'])) ? $_POST['SaleHeader']['customer_id'] : '';

            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_address' => CHtml::value($customer, 'address'),
            );
            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id)) {
            $sale = new SaleComponent(new SaleHeader, array());
        } else {
            $saleHeader = $this->loadModel($id);
            $sale = new SaleComponent($saleHeader, $saleHeader->saleDetails);
        }

        return $sale;
    }

    public function loadModel($id) {
        $model = SaleHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($sale) {
        if (isset($_POST['SaleHeader'])) {
            $sale->header->attributes = $_POST['SaleHeader'];
        }
        if (isset($_POST['SaleDetail'])) {
            foreach ($_POST['SaleDetail'] as $i => $item) {
                if (isset($sale->details[$i]))
                    $sale->details[$i]->attributes = $item;
                else {
                    $detail = new SaleDetail();
                    $detail->attributes = $item;
                    $sale->details[] = $detail;
                }
            }
            if (count($_POST['SaleDetail']) < count($sale->details))
                array_splice($sale->details, $i + 1);
        }
        else
            $sale->details = array();
    }

}

?>
