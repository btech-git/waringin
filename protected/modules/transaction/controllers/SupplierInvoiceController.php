<?php

class SupplierInvoiceController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('classifyCreate')))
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
        $supplierInvoice = $this->instantiate(null);

        $supplierInvoice->generateCodeNumber(date('m'), date('y'));

        $purchaseInvoiceHeader = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());
        $purchaseInvoiceHeaderDataProvider = $purchaseInvoiceHeader->searchBySupplierInvoice();

        $purchaseInvoiceHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($supplierInvoice);
            if ($supplierInvoice->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $supplierInvoice->header->id));
        }

        $this->render('create', array(
            'supplierInvoice' => $supplierInvoice,
            'purchaseInvoiceHeader' => $purchaseInvoiceHeader,
            'purchaseInvoiceHeaderDataProvider' => $purchaseInvoiceHeaderDataProvider
        ));
    }

    public function actionUpdate($id) {
        $supplierInvoice = $this->instantiate($id);
        ;

        $purchaseInvoiceHeader = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());
        $purchaseInvoiceHeaderDataProvider = $purchaseInvoiceHeader->searchBySupplierInvoice();

        $purchaseInvoiceHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($supplierInvoice);
            if ($supplierInvoice->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $supplierInvoice->header->id));
        }

        $this->render('update', array(
            'supplierInvoice' => $supplierInvoice,
            'purchaseInvoiceHeader' => $purchaseInvoiceHeader,
            'purchaseInvoiceHeaderDataProvider' => $purchaseInvoiceHeaderDataProvider
        ));
    }

    public function actionView($id) {
        $model = $this->loadModel($id);

        $this->render('view', array(
            'model' => $model,
        ));
    }

    public function actionMemo($id) {
        $this->render('memo', array(
            'model' => $this->loadModel($id)
        ));
    }

    public function actionAdmin() {
        $model = new SupplierInvoice('search');
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $model->unsetAttributes();
        if (isset($_GET['SupplierInvoice']))
            $model->attributes = $_GET['SupplierInvoice'];

        //$model = Search::bind(new SupplierInvoice('search'), isset($_GET['SupplierInvoice']) ? $_GET['SupplierInvoice'] : array( ));

        $dataProvider = $model->searchForAdmin();

        $dataProvider->criteria->with = array(
            'purchaseInvoiceHeader:resetScope' => array(
                'with' => array(
                    'classifyHeader:resetScope' => array(
                        'with' => array(
                            'receiveHeader:resetScope' => array(
                                'with' => array(
                                    'purchaseHeader:resetScope' => array(
                                        'with' => array(
                                            'supplier:resetScope'
                                        )
                                    )
                                )
                            ),
                        ),
                    ),
                )
            )
        );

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
            'model' => $model,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionAjaxJsonPurchaseInvoiceHeader() {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoiceId = (isset($_POST['SupplierInvoice']['purchase_invoice_header_id'])) ? $_POST['SupplierInvoice']['purchase_invoice_header_id'] : '';
            $purchaseInvoiceHeader = PurchaseInvoiceHeader::model()->findByPk($purchaseInvoiceId);

            $object = array(
                'purchaseInvoiceHeader' => $purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
                'purchaseInvoiceDate' => CHtml::encode(Yii::app()->dateFormatter->format('d-MMMM-yyyy', CHtml::value($purchaseInvoiceHeader, 'date'))),
                'purchaseInvoiceSupplier' => CHtml::encode(CHtml::value($purchaseInvoiceHeader, 'classifyHeader.receiveHeader.purchaseHeader.supplier.name')),
                'purchaseInvoiceTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceHeader, 'grandTotalByUpdateForSupplierInvoice'))),
            );
            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $supplierInvoice = new SupplierInvoiceComponent(new SupplierInvoice());
        else {
            $supplierInvoiceHeader = $this->loadModel($id);
            $supplierInvoice = new SupplierInvoiceComponent($supplierInvoiceHeader);
        }

        return $supplierInvoice;
    }

    public function loadState($supplierInvocie) {
        if (isset($_POST['SupplierInvoice'])) {
            $supplierInvocie->header->attributes = $_POST['SupplierInvoice'];
        }
    }

    public function loadModel($id) {
        $model = SupplierInvoice::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'No model found.');
        return $model;
    }

}