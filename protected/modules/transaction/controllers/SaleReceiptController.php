<?php

class SaleReceiptController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('saleReceiptCreate')))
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

    public function loadModel($id) {
        $model = SaleReceiptHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($saleReceipt) {
        if (isset($_POST['SaleReceiptHeader'])) {
            $saleReceipt->header->attributes = $_POST['SaleReceiptHeader'];
        }
        if (isset($_POST['SaleReceiptDetail'])) {
            foreach ($_POST['SaleReceiptDetail'] as $i => $item) {
                if (isset($saleReceipt->details[$i]))
                    $saleReceipt->details[$i]->attributes = $item;
                else {
                    $detail = new SaleReceiptDetail();
                    $detail->attributes = $item;
                    $saleReceipt->details[] = $detail;
                }
            }
            if (count($_POST['SaleReceiptDetail']) < count($saleReceipt->details))
                array_splice($saleReceipt->details, $i + 1);
        }
        else
            $saleReceipt->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $saleReceipt = new SaleReceipt(new SaleReceiptHeader(), array());
        else {
            $saleReceiptHeader = $this->loadModel($id);
            $saleReceipt = new SaleReceipt($saleReceiptHeader, $saleReceiptHeader->saleReceiptDetails);
        }

        return $saleReceipt;
    }

    public function actionCreate() {
        $saleReceipt = $this->instantiate(null);
        $saleReceipt->header->admin_id = Yii::app()->user->id;

        $saleReceipt->generateCodeNumber(date('m'), date('y'));

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();

        $saleInvoice = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());

        $customerId = isset($_GET['SaleReceiptHeader']['customer_id']) ? $_GET['SaleReceiptHeader']['customer_id'] : '';

        $saleInvoiceDataProvider = $saleInvoice->searchBySaleReceipt();

        $saleInvoiceDataProvider->criteria->with = array(
            'deliveryHeader' => array(
                'with' => array(
                    'saleHeader' => array(
                        'with' => 'customer'
                    ),
                ),
            ),
        );

        if (!empty($customerId)) {
            $saleInvoiceDataProvider->criteria->addCondition("saleHeader.customer_id = :customer_id");
            $saleInvoiceDataProvider->criteria->params[':customer_id'] = $customerId;
        }

        if (isset($_POST['Submit'])) {
            $this->loadState($saleReceipt);
            if ($saleReceipt->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleReceipt->header->id));
        }

        $this->render('create', array(
            'saleReceipt' => $saleReceipt,
            'saleInvoice' => $saleInvoice,
            'customer' => $customer,
            'saleInvoiceDataProvider' => $saleInvoiceDataProvider,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionView($id) {
        $saleReceipt = $this->loadModel($id);

        $customer = $saleReceipt->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_receipt_header_id', $saleReceipt->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('SaleReceiptDetail', array(
                    'criteria' => $criteria,
                ));

        $detailsDataProvider->criteria->with = array(
            'saleInvoice:resetScope' => array(
                'with' => array('deliveryHeader:resetScope' => array(
                        'with' => array('deliveryDetails:resetScope' => array(
                                'with' => array('saleDetail:resetScope' => array(
                                        'with' => array('saleHeader:resetScope' => array(
                                                'with' => 'customer:resetScope'
                                        ))
                                ))
                        ))
                )),
            )
        );

        $this->render('view', array(
            'saleReceipt' => $saleReceipt,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $saleReceipt = $this->loadModel($id);

        $customer = $saleReceipt->customer(array('scopes' => 'resetScope'));

        $saleReceiptDetails = $saleReceipt->saleReceiptDetails(array(
            'with' => array(
                'saleInvoice:resetScope' => array(
                    'with' => array('deliveryHeader:resetScope' => array(
                            'with' => array('deliveryDetails:resetScope' => array(
                                    'with' => array('saleDetail:resetScope' => array(
                                            'with' => array('saleHeader:resetScope' => array(
                                                    'with' => 'customer:resetScope'
                                            ))
                                    ))
                            ))
                    )),
            )),
            'condition' => 'saleReceiptDetails.is_inactive = 0'
                ));

        $this->render('memo', array(
            'saleReceipt' => $saleReceipt,
            'customer' => $customer,
            'saleReceiptDetails' => $saleReceiptDetails,
        ));
    }

    public function actionAdmin() {
        $saleReceipt = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());

//		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//		$saleReceipt->normalizeCnMonthBy($cnMonth);

        $dataProvider = $saleReceipt->resetScope()->search();
        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );
        $dataProvider->sort->attributes = array(
            'cn_ordinal' => 't.id',
            'date' => 't.date',
            'due_date' => 't.due_date',
            'customerId' => 'customer.id',
        );

        $this->render('admin', array(
            'saleReceipt' => $saleReceipt,
            'dataProvider' => $dataProvider,
//			'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionUpdate($id) {
        $saleReceipt = $this->instantiate($id);
        $saleReceipt->header->admin_id = 1; //Yii::app()->user->id;

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();

        $saleInvoice = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());

        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $saleInvoice->normalizeCnMonthBy($cnMonth);

        $saleInvoiceDataProvider = $saleInvoice->search();
        /*
          $saleInvoiceDataProvider = $saleInvoice->searchBySaleReceipt();
          $saleInvoiceDataProvider->criteria->with = array(
          'saleHeader:resetScope' => array(
          'with'=>array('customer:resetScope',
          ),
          ),
          );
         */
        if (isset($_POST['Submit'])) {
            $this->loadState($saleReceipt);
            if ($saleReceipt->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleReceipt->header->id));
        }

        $this->render('update', array(
            'saleReceipt' => $saleReceipt,
            'saleInvoice' => $saleInvoice,
            'customer' => $customer,
            'cnMonth' => strtoupper($cnMonth),
            'saleInvoiceDataProvider' => $saleInvoiceDataProvider,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $saleReceipt = $this->instantiate($id);

            if ($saleReceipt->delete(Yii::app()->db))
                Yii::app()->user->setFlash('message', 'Delete Successful.');
            else
                Yii::app()->user->setFlash('message', 'Delete Failed.');

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['SaleReceiptHeader']['customer_id'])) ? $_POST['SaleReceiptHeader']['customer_id'] : '';

            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_address' => CHtml::value($customer, 'address'),
                'customer_city' => CHtml::value($customer, 'city'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddSaleInvoice($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);

            $this->loadState($saleReceipt);

            if (isset($_POST['SaleInvoiceId']))
                $saleReceipt->addDetail($_POST['SaleInvoiceId']);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);

            $this->loadState($saleReceipt);

            if (isset($_POST['SaleReceiptHeader']['customer_id']))
                $saleReceipt->resetDetail($_POST['SaleReceiptHeader']['customer_id']);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);

            $this->loadState($saleReceipt);

            $saleReceipt->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

}