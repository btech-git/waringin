<?php

class DeliveryController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('deliveryCreate')))
                $this->redirect(array('/site/login'));
        }

        if ($filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('administrator')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $delivery = $this->instantiate(null);
        $delivery->generateCodeNumber(date('m'), date('y'));
        $delivery->header->admin_id = Yii::app()->user->id;

        $saleHeader = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());

        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $saleHeaderDataProvider = $saleHeader->searchByDelivery();
        $saleHeaderDataProvider->criteria->with = array(
            'customer',
        );


        $saleHeaderDataProvider->criteria->addCondition("customer.company LIKE :company");
        $saleHeaderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $saleHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($delivery);
            if ($delivery->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $delivery->header->id));
        }

        $this->render('create', array(
            'delivery' => $delivery,
            'saleHeader' => $saleHeader,
            'saleHeaderDataProvider' => $saleHeaderDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionView($id) {
        $delivery = $this->loadModel($id);

        $customer = $delivery->saleHeader->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('delivery_header_id', $delivery->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('DeliveryDetail', array(
                    'criteria' => $criteria,
                ));

        if (isset($_POST['PrintInvoice'])) {
            $saleInvoice = SaleInvoice::model()->findByAttributes(array('delivery_header_id' => $id));

            if ($saleInvoice == null) {
                Yii::app()->user->setFlash('error', 'Invoice Not Found');
                $this->refresh();
            } else {
                $this->actionMemoInvoice($id);
                break;
            }
        }

        $this->render('view', array(
            'delivery' => $delivery,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $delivery = $this->instantiate($id);

        if (isset($_POST['Submit'])) {
            $this->loadState($delivery);
            if ($delivery->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $delivery->header->id));
        }

        $this->render('update', array(
            'delivery' => $delivery
        ));
    }

    public function actionMemo($id) {
        $this->render('memo', array(
            'delivery' => $this->loadModel($id)
        ));
    }

//    public function actionMemoInvoice($id) {
//
//        $deliveryHeader = $this->loadModel($id);
//
////                $saleInvoice = SaleInvoice::model()->findByAttributes(array('delivery_header_id' => $id));
//
//        $this->render('memo_invoice', array(
////			'saleInvoice' => $saleInvoice,
//            'deliveryHeader' => $deliveryHeader,
//        ));
//    }

    public function actionAdmin() {
        $delivery = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $sale = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());

        $saleCnOrdinal = isset($_GET['SaleCnOrdinal']) ? $_GET['SaleCnOrdinal'] : '';
        $saleCnMonth = isset($_GET['SaleCnMonth']) ? $_GET['SaleCnMonth'] : '';
        $saleCnYear = isset($_GET['SaleCnYear']) ? $_GET['SaleCnYear'] : '';

        $dataProvider = $delivery->resetScope()->search();
        //$dataProvider = ReceiveHeader::searchByPurchaseOrder($receiveItem, $purchase);

        $dataProvider->criteria->with = array(
            'saleHeader:resetScope' => array(
                'with' => array(
                    'customer:resetScope',
                ),
            ),
        );

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'saleHeaderId' => 'saleHeader.id',
            'customerCompanyName' => 'customer.company',
        );

//		$dataProvider->criteria->compare('saleHeader.cn_ordinal', $saleCnOrdinal);
//		$dataProvider->criteria->compare('saleHeader.cn_month', $saleCnMonth);
//		$dataProvider->criteria->compare('saleHeader.cn_year', $saleCnYear);
//		$dataProvider->criteria->addCondition("customer.company LIKE :customer");
//		$dataProvider->criteria->params[':company'] = "%{$customerCompany}%";


        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'delivery' => $delivery,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'sale' => $sale,
            'saleCnOrdinal' => $saleCnOrdinal,
            'saleCnMonth' => $saleCnMonth,
            'saleCnYear' => $saleCnYear,
        ));
    }

    public function actionAjaxJsonSale($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $delivery = $this->instantiate($id);
            $this->loadState($delivery);

            $saleHeader = SaleHeader::model()->findByPk($_POST['DeliveryHeader']['sale_header_id']);

            $object = array(
                'sale_header_code_number' => ($saleHeader === null) ? '' : $saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT),
                'sale_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleHeader, 'date')))),
                'customer_company' => $saleHeader->customer->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $delivery = $this->instantiate($id);
            $this->loadState($delivery);

            if (isset($_POST['DeliveryHeader']['sale_header_id']))
                $delivery->addDetail($_POST['DeliveryHeader']['sale_header_id']);

            $this->renderPartial('_detail', array(
                'delivery' => $delivery,
            ));
        }
    }

    public function actionAjaxJsonTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $delivery = $this->instantiate($id);
            $this->loadState($delivery);

            $object = array(
                'total' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($delivery, 'total')))
            );

            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $delivery = new DeliveryComponent(new DeliveryHeader(), array());
        else {
            $deliveryHeader = $this->loadModel($id);
            $delivery = new DeliveryComponent($deliveryHeader, $deliveryHeader->deliveryDetails);
        }

        return $delivery;
    }

    public function loadModel($id) {
        $model = DeliveryHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$delivery) {
        if (isset($_POST['DeliveryHeader'])) {
            $delivery->header->attributes = $_POST['DeliveryHeader'];
        }

        if (isset($_POST['DeliveryDetail'])) {
            foreach ($_POST['DeliveryDetail'] as $i => $item) {
                if (isset($delivery->details[$i]))
                    $delivery->details[$i]->attributes = $item;
                else {
                    $detail = new DeliveryDetail();
                    $detail->attributes = $item;
                    $delivery->details[] = $detail;
                }
            }
            if (count($_POST['DeliveryDetail']) < count($delivery->details))
                array_splice($delivery->details, $i + 1);
        }
        else
            $delivery->details = array();
    }

}

?>
