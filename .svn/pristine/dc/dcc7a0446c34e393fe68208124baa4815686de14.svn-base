<?php

class SaleInvoiceController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('saleInvoiceCreate')))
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
        $model = SaleInvoice::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState($saleInvoice) {
        if (isset($_POST['SaleInvoice'])) {
            $saleInvoice->header->attributes = $_POST['SaleInvoice'];
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $saleInvoice = new SaleInvoiceComponent(new SaleInvoice(), array());
        else {
            $saleInvoice = $this->loadModel($id);
            $saleInvoice = new SaleInvoiceComponent($saleInvoice);
        }

        return $saleInvoice;
    }

    public function actionCreate() {
        $saleInvoice = $this->instantiate(null);
        $saleInvoice->header->date = date('Y-m-d');
        $saleInvoice->header->admin_id = Yii::app()->user->id;
        $saleInvoice->generateCodeNumber(date('m'), date('y'));

        $deliveryHeader = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : array());
        $customerId = isset($_GET['CustomerId']) ? $_GET['CustomerId'] : '';
        $customerCompany = isset($_GET['DeliveryHeader']['customerCompany']) ? $_GET['DeliveryHeader']['customerCompany'] : ''; //from pop up filter

        $deliveryHeaderDataProvider = $deliveryHeader->searchBySaleInvoice();
        $deliveryHeaderDataProvider->criteria->with = array(
            'saleHeader:resetScope' => array(
                'with' => 'customer:resetScope',
            ),
        );

//		$deliveryHeaderDataProvider->criteria->addCondition("customer.company LIKE :company");
//		$deliveryHeaderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        if (!empty($customerId)) {
            $deliveryHeaderDataProvider->criteria->addCondition('saleHeader.customer_id = :company');
            $deliveryHeaderDataProvider->criteria->params[':company'] = $customerId;
        }

        $deliveryHeaderDataProvider->sort->attributes = array(
            'cn_ordinal' => 't.id',
            'date' => 't.date',
            'saleOrderId' => 'saleHeader.id',
//			'customerCompany' => 'customer.company'
        );



        $customerCompanyName = isset($_GET['CustomerCompanyName']) ? $_GET['CustomerCompanyName'] : ''; //from hidden field
        $saleReturnHeader = Search::bind(new SaleReturnHeader('search'), isset($_GET['SaleReturn']) ? $_GET['SaleReturn'] : array());
        $saleReturnHeaderDataProvider = $saleReturnHeader->search();
        $saleReturnHeaderDataProvider->criteria->with = array(
            'customer'
        );
        $saleReturnHeaderDataProvider->criteria->addCondition('t.id NOT IN (
			SELECT sale_return_header_id from ' . $saleInvoice->header->tableName() . ' GROUP BY sale_return_header_id
		)');

        $saleReturnHeaderDataProvider->criteria->compare('customer.company', $customerCompanyName, TRUE);

        if (isset($_POST['Submit'])) {
            $this->loadState($saleInvoice);
            if ($saleInvoice->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleInvoice->header->id));
        }

        $this->render('create', array(
            'saleInvoice' => $saleInvoice,
            'deliveryHeader' => $deliveryHeader,
            'deliveryHeaderDataProvider' => $deliveryHeaderDataProvider,
            'customerCompany' => $customerCompany,
            'saleReturnHeader' => $saleReturnHeader,
            'saleReturnHeaderDataProvider' => $saleReturnHeaderDataProvider,
            'customerId' => $customerId,
        ));
    }

    public function actionView($id) {
        $saleInvoice = $this->loadModel($id);

        $customer = $saleInvoice->deliveryHeader->saleHeader->customer(array('scopes' => 'resetScope'));


        $deliveryHeader = $saleInvoice->deliveryHeader(array(
            'scopes' => 'resetScope',
            'with' => array('deliveryDetails:resetScope' => array(
                    'with' => array('saleDetail:resetScope' => array(
                            'with' => array('saleHeader:resetScope' => array(
                                    'with' => array('customer:resetScope' => array(
                                    ))
                            ))
                    )),
            ))
                ));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_invoice_id', $saleInvoice->id);

        $criteria = new CDbCriteria;
        $criteria->compare('delivery_header_id', $deliveryHeader->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('DeliveryDetail', array(
                    'criteria' => $criteria,
                ));

        $detailsDataProvider->criteria->with = array(
            'saleDetail:resetScope' => array(
                'with' => array('item:resetScope')
            )
        );

        $paymentCriteria = new CDbCriteria;
        $paymentCriteria->compare('sale_invoice_id', $id);


        $this->render('view', array(
            'saleInvoice' => $saleInvoice,
            'deliveryHeader' => $deliveryHeader,
            'detailsDataProvider' => $detailsDataProvider,
            'customer' => $customer,
        ));
    }

//	

    public function actionMemo($id) {
        $saleInvoice = $this->loadModel($id);
        $deliveryHeader = DeliveryHeader::model()->findByPk($saleInvoice->delivery_header_id);

        $this->render('memo', array(
            'saleInvoice' => $saleInvoice,
            'deliveryHeader' => $deliveryHeader,
        ));
    }

    public function actionAdmin() {
        $saleInvoice = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());

        $customerCompany = (isset($_GET['CustomerCompany'])) ? $_GET['CustomerCompany'] : '';

        $dataProvider = $saleInvoice->resetScope()->search();


        $dataProvider->criteria->with = array(
            'deliveryHeader:resetScope' => array(
                'with' => array(
                    'deliveryDetails:resetScope' => array(
                        'with' => 'saleDetail:resetScope'
                    ),
                    'saleHeader:resetScope' => array(
                        'with' => 'customer:resetScope',
                    ),
                ),
            ),
        );

        $dataProvider->sort->attributes = array(
            'cn_ordinal' => 't.id',
            'date' => 't.date',
            'due_date' => 't.due_date',
            'saleOrderId' => 'saleHeader.id',
            'customerCompany' => 'customer.company',
            'is_inactive' => 't.is_inactive'
        );

        $dataProvider->criteria->addCondition("customer.company LIKE :company");
        $dataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $this->render('admin', array(
            'saleInvoice' => $saleInvoice,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionUpdate($id) {
        $saleInvoice = $this->instantiate($id);

        $deliveryHeader = Search::bind(new DeliveryHeader('search'), isset($_GET['DeliveryHeader']) ? $_GET['DeliveryHeader'] : array());

        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : ''; //from pop up filter
        $customerId = isset($_GET['CustomerId']) ? $_GET['CustomerId'] : '';

        $deliveryHeaderDataProvider = $deliveryHeader->searchBySaleInvoice();
        $deliveryHeaderDataProvider->criteria->with = array(
            'saleHeader:resetScope' => array(
                'with' => 'customer:resetScope',
            ),
        );

        $deliveryHeaderDataProvider->criteria->addCondition("customer.company LIKE :company");
        $deliveryHeaderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $deliveryHeaderDataProvider->sort->attributes = array(
            'cn_ordinal' => 't.id',
            'date' => 't.date',
            'saleOrderId' => 'saleHeader.id',
            'customerCompany' => 'customer.company'
        );

        if (!empty($customerId)) {
            $deliveryHeaderDataProvider->criteria->addCondition('saleHeader.customer_id = :company');
            $deliveryHeaderDataProvider->criteria->params[':company'] = $customerId;
        }


        $customerCompanyName = isset($_GET['CustomerCompanyName']) ? $_GET['CustomerCompanyName'] : ''; //from hidden field
        $saleReturnHeader = Search::bind(new SaleReturnHeader('search'), isset($_GET['SaleReturn']) ? $_GET['SaleReturn'] : array());
        $saleReturnHeaderDataProvider = $saleReturnHeader->search();
        $saleReturnHeaderDataProvider->criteria->with = array(
            'customer'
        );
        $saleReturnHeaderDataProvider->criteria->addCondition('t.id NOT IN (
                        SELECT sale_return_header_id from ' . $saleInvoice->header->tableName() . ' GROUP BY sale_return_header_id
                )');

        $saleReturnHeaderDataProvider->criteria->compare('customer.company', $customerCompanyName, TRUE);

        if (isset($_POST['Submit'])) {
            $this->loadState($saleInvoice);
            if ($saleInvoice->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleInvoice->header->id));
        }

        $this->render('create', array(
            'saleInvoice' => $saleInvoice,
            'deliveryHeader' => $deliveryHeader,
            'deliveryHeaderDataProvider' => $deliveryHeaderDataProvider,
            'customerCompany' => $customerCompany,
            'saleReturnHeader' => $saleReturnHeader,
            'saleReturnHeaderDataProvider' => $saleReturnHeaderDataProvider,
            'customerId' => $customerId,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $model = $this->instantiate($id);

            if ($model->delete(Yii::app()->db))
                Yii::app()->user->setFlash('message', 'Delete Successful.');
            else
                Yii::app()->user->setFlash('message', 'Delete Failed.');

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonDateChanged($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);

            $this->loadState($saleInvoice);

            $deliveryHeader = $saleInvoice->header->deliveryHeader(array(
                'scopes' => 'resetScope',
                'with' => array(
                    'deliveryDetails:resetScope' => array(
                        'with' => array('saleDetail:resetScope' => array(
                                'with' => array('saleHeader:resetScope' => array(
                                        'with' => array('customer:resetScope')
                                ))
                        ))
                    )
                ),
                    ));

            $date = $_POST['SaleInvoice']['date'];

            $dueDays = $deliveryHeader->saleHeader->customer->invoice_due_days;
            $dueDate = date('Y-m-d', strtotime("+{$dueDays} days", strtotime($date)));

            $object = array(
                'due_date_formatted' => CHtml::encode(Yii::app()->dateFormatter->format('yyyy-MM-dd', strtotime($dueDate))),
                'customer_top' => $deliveryHeader->saleHeader->customer->invoice_due_days . ' hari',
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonDateDifference($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $startDate = $_POST['SaleInvoice']['date'];
            $endDate = $_POST['SaleInvoice']['due_date'];

            $dateDiff = intval((strtotime($endDate) - strtotime($startDate)) / 3600 / 24);

            $object = array(
                'customer_top' => $dateDiff . ' hari',
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonDelivery($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);

            $this->loadState($saleInvoice);

            $deliveryHeader = $saleInvoice->header->deliveryHeader(array(
                'scopes' => 'resetScope',
                'with' => array(
                    'deliveryDetails:resetScope' => array(
                        'with' => array('saleDetail:resetScope' => array(
                                'with' => array('saleHeader:resetScope' => array(
                                        'with' => array('customer:resetScope')
                                ))
                        ))
                    )
                ),
                    ));





            $object = array(
                'delivery_header_codeNumber' => $deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT),
                'customer_company' => $deliveryHeader->saleHeader->customer->company,
                'delivery_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($deliveryHeader, 'date')))),
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlShowDelivery($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);

            $this->loadState($saleInvoice);

            $delivery = DeliveryHeader::model()->findByPk(isset($_POST['SaleInvoice']['delivery_header_id']) ? $_POST['SaleInvoice']['delivery_header_id'] : '');
            if ($delivery === null)
                $delivery = DeliveryHeader::model();

            $this->renderPartial('_detail', array(
                'saleInvoice' => $saleInvoice,
                'delivery' => $delivery,
            ));
        }
    }

    public function actionAjaxJsonSaleReturn($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleInvoice = $this->instantiate($id);

            $this->loadState($saleInvoice);

            $saleReturnHeader = SaleReturnHeader::model()->findByPk($saleInvoice->header->sale_return_header_id);

            $object = array(
                'sale_return_header_codeNumber' => $saleReturnHeader->getCodeNumber(SaleReturnHeader::CN_CONSTANT),
                'sale_return_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleReturnHeader, 'date')))),
                'amount' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleReturnHeader, 'grandTotal')))
            );

            echo CJSON::encode($object);
        }
    }

}