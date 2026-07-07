<?php

class PurchaseInvoiceController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('purchaseInvoiceCreate')))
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
        $purchaseInvoice = $this->instantiate(null);
        $purchaseInvoice->generateCodeNumber(date('m'), date('y'));
        $purchaseInvoice->header->admin_id = Yii::app()->user->id;

        $classifyHeader = Search::bind(new ClassifyHeader('search'), isset($_GET['ClassifyHeader']) ? $_GET['ClassifyHeader'] : array());
        $classifyHeaderDataProvider = $classifyHeader->searchForPurchaseInvoice();

        $classifyHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseInvoice);
            if ($purchaseInvoice->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchaseInvoice->header->id));
        }

        $this->render('create', array(
            'purchaseInvoice' => $purchaseInvoice,
            'classifyHeader' => $classifyHeader,
            'classifyHeaderDataProvider' => $classifyHeaderDataProvider
        ));
    }

    public function actionUpdate($id) {
        $purchaseInvoice = $this->instantiate($id);
        ;

        $classifyHeader = Search::bind(new ClassifyHeader('search'), isset($_GET['ClassifyHeader']) ? $_GET['ClassifyHeader'] : array());
        $classifyHeaderDataProvider = $classifyHeader->searchForPurchaseInvoice();

        $classifyHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($purchaseInvoice);
            if ($purchaseInvoice->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $purchaseInvoice->header->id));
        }

        $this->render('update', array(
            'purchaseInvoice' => $purchaseInvoice,
            'classifyHeader' => $classifyHeader,
            'classifyHeaderDataProvider' => $classifyHeaderDataProvider
        ));
    }

    public function actionView($id) {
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


        $this->render('view', array(
            'model' => $model,
            'classifyDetailDataProvider' => $classifyDetailDataProvider,
            'classifyWasteDataProvider' => $classifyWasteDataProvider,
            'purchaseInvoiceDetailDataProvider' => $purchaseInvoiceDetailDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->render('memo', array(
            'model' => $this->loadModel($id)
        ));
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

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            if (isset($_POST['PurchaseInvoiceHeader']['classify_header_id']))
                $purchaseInvoice->addDetails($_POST['PurchaseInvoiceHeader']['classify_header_id']);

            $this->renderPartial('_detail', array(
                'purchaseInvoice' => $purchaseInvoice,
            ));
        }
    }

//	public function actionAjaxHtmlRemoveDetail($id, $index) {
//		if (Yii::app()->request->isAjaxRequest) {
//			$purchase = $this->instantiate($id);
//			$this->loadState($purchase);
//			
//			$purchase->removeDetailAt($index);
//
//			$this->renderPartial('_detail', array(
//				'purchase' => $purchase,
//			));
//		}
//	}

    public function actionAjaxJsonClassifyHeader() {
        if (Yii::app()->request->isAjaxRequest) {
            $classifyHeaderId = (isset($_POST['PurchaseInvoiceHeader']['classify_header_id'])) ? $_POST['PurchaseInvoiceHeader']['classify_header_id'] : '';
            $classifyHeader = ClassifyHeader::model()->findByPk($classifyHeaderId);

            $purchaseHeader = $classifyHeader->receiveHeader->purchaseHeader;
            $purchaseNumber = $purchaseHeader->purchaseDetailItems != null ? $purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_ITEM) : $purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT);

            $receiveHeader = $classifyHeader->receiveHeader;
            $receiveNumber = $receiveHeader->receiveDetailItems != null ? $receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM) : $receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT);

            $object = array(
                'supplierCompany' => $classifyHeader->receiveHeader->purchaseHeader->supplier->company,
                'purchaseHeaderNumber' => $purchaseNumber,
                'purchaseHeaderDate' => CHtml::encode(Yii::app()->dateFormatter->format('d-MMMM-yyyy', CHtml::value($classifyHeader, 'receiveHeader.purchaseHeader.date'))),
                'receiveHeaderNumber' => $receiveNumber,
                'receiveHeaderDate' => CHtml::encode(Yii::app()->dateFormatter->format('d-MMMM-yyyy', CHtml::value($classifyHeader, 'receiveHeader.date'))),
                'classifyHeaderNumber' => $classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT),
                'classifyHeaderDate' => CHtml::encode(Yii::app()->dateFormatter->format('d-MMMM-yyyy', CHtml::value($classifyHeader, 'date'))),
                'classifyHeaderDelivery' => $classifyHeader->getFlagLiteral(CHtml::value($classifyHeader, 'receiveHeader.purchaseHeader.is_delivered'))
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id, $index, $productCategoryIdTop) {
        if (Yii::app()->request->isAjaxRequest) {

            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $object = array(
                'unitPrice' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->details[$index], 'unit_price'))),
                'total' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->details[$index], 'total'))),
                'totalProductCategoryTop' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->getSubTotalPurchaseDetailByUpdate($productCategoryIdTop))),
                'totalClassify' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->totalClassifyByUpdate)),
                'grandTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->getGrandTotalByUpdate()))
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotalMiscellaneous($id) {
        if (Yii::app()->request->isAjaxRequest) {

            $purchaseInvoice = $this->instantiate($id);
            $this->loadState($purchaseInvoice);

            $object = array(
                'subTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->subTotalByUpdate)),
                'grandTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->grandTotalByUpdate)),                
            );

            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $purchaseInvoice = new PurchaseInvoice(new PurchaseInvoiceHeader(), array());
        else {
            $purchaseInvoiceHeader = $this->loadModel($id);
            $purchaseInvoice = new PurchaseInvoice($purchaseInvoiceHeader, $purchaseInvoiceHeader->purchaseInvoiceDetails);
        }

        return $purchaseInvoice;
    }

    public function loadModel($id) {
        $model = PurchaseInvoiceHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'No model found.');
        return $model;
    }

    public function loadState($purchaseInvoice) {
        if (isset($_POST['PurchaseInvoiceHeader'])) {
            $purchaseInvoice->header->attributes = $_POST['PurchaseInvoiceHeader'];
        }

        if (isset($_POST['PurchaseInvoiceDetail'])) {
            foreach ($_POST['PurchaseInvoiceDetail'] as $i => $item) {
                if (isset($purchaseInvoice->details[$i]))
                    $purchaseInvoice->details[$i]->attributes = $item;
                else {
                    $detail = new PurchaseInvoiceDetail();
                    $detail->attributes = $item;
                    $purchaseInvoice->details[] = $detail;
                }
            }
            if (count($_POST['PurchaseInvoiceDetail']) < count($purchaseInvoice->details))
                array_splice($purchaseInvoice->details, $i + 1);
        }
        else
            $purchaseInvoice->details = array();
    }

}