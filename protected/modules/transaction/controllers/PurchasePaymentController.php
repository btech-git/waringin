<?php

class PurchasePaymentController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'adminItem' 
            || $filterChain->action->id === 'payment' 
            || $filterChain->action->id === 'admin'
            || $filterChain->action->id === 'paymentItem'
        ) {
            if (!(Yii::app()->user->checkAccess('purchasePaymentCreate')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionAdmin() {
        $model = Search::bind(new PurchaseInvoiceHeader('search'), isset($_GET['PurchaseInvoiceHeader']) ? $_GET['PurchaseInvoiceHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $dataProvider = $model->searchForAdmin();

        $dataProvider->criteria->with = array(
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

    public function actionAdminItem() {
        $model = Search::bind(new PurchaseInvoiceItem('search'), isset($_GET['PurchaseInvoiceItem']) ? $_GET['PurchaseInvoiceItem'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $dataProvider = $model->search();

        $dataProvider->criteria->with = array(
            'receiveHeader:resetScope' => array(
                'with' => array(
                    'purchaseHeader:resetScope' => array(
                        'with' => array(
                            'supplier:resetScope'
                        )
                    )
                )
            ),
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

        $this->render('adminItem', array(
            'model' => $model,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionPayment($id) {
        $model = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('purchase_invoice_header_id', $id);
        $criteria->compare('t.is_inactive', 0);

        $purchaseInvoiceDetailDataProvider = new CActiveDataProvider('PurchaseInvoiceDetail', array(
                    'criteria' => $criteria,
                    'pagination' => false
                ));

        $criteria = new CDbCriteria;
        $criteria->compare('classify_header_id', $model->classify_header_id);
        $criteria->compare('t.is_inactive', 0);

        $classifyDetailDataProvider = new CActiveDataProvider('ClassifyDetail', array(
                    'criteria' => $criteria,
                    'pagination' => false
                ));

        $classifyWasteDataProvider = new CActiveDataProvider('ClassifyWaste', array(
                    'criteria' => $criteria,
                    'pagination' => false
                ));

        if (isset($_POST['Submit']) && (int) $model->is_paid === PurchaseInvoiceHeader::PENDING) {
            $model->is_paid = PurchaseInvoiceHeader::PAID;
            $model->save();
            $this->redirect(array('admin'));
        }

        $this->render('payment', array(
            'model' => $model,
            'classifyDetailDataProvider' => $classifyDetailDataProvider,
            'classifyWasteDataProvider' => $classifyWasteDataProvider,
            'purchaseInvoiceDetailDataProvider' => $purchaseInvoiceDetailDataProvider,
        ));
    }

    public function actionPaymentItem($id) {
        $model = $this->loadModelItem($id);

        $criteria = new CDbCriteria;
        $criteria->compare('receive_header_id', $model->receive_header_id);
        $criteria->compare('t.is_inactive', 0);

        $receiveDetailDataProvider = new CActiveDataProvider('ReceiveDetailItem', array(
                    'criteria' => $criteria,
                    'pagination' => false
                ));

        if (isset($_POST['Submit']) && (int) $model->is_paid === PurchaseInvoiceHeader::PENDING) {
            $model->is_paid = PurchaseInvoiceHeader::PAID;
            $model->save();
            $this->redirect(array('adminItem'));
        }

        $this->render('paymentItem', array(
            'model' => $model,
            'receiveDetailDataProvider' => $receiveDetailDataProvider,
        ));
    }

    public function loadModel($id) {
        $model = PurchaseInvoiceHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'No model found.');
        return $model;
    }

    public function loadModelItem($id) {
        $model = PurchaseInvoiceItem::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'No model found.');
        return $model;
    }

}
