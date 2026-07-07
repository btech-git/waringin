<?php

class ProductionRequestController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('productionRequestCreate')))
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
        $productionRequest = $this->instantiate(null);
        $productionRequest->addDetails();
        $productionRequest->generateCodeNumber(date('m'), date('y'));
        $productionRequest->header->admin_id = Yii::app()->user->id;
        $productionRequest->header->date_request = date('Y-m-d');

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $dataProvider = $product->search();

        if (isset($_POST['Submit'])) {
            $this->loadState($productionRequest);

            if ($productionRequest->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $productionRequest->header->id));
            }
        }

        $this->render('create', array(
            'productionRequest' => $productionRequest,
            'product' => $product,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionUpdate($id) {
        $productionRequest = $this->instantiate($id);

        $product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array());
        $dataProvider = $product->search();

        if (isset($_POST['Submit'])) {
            $this->loadState($productionRequest);
            if ($productionRequest->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $productionRequest->header->id));
        }

        $this->render('update', array(
            'productionRequest' => $productionRequest,
            'product' => $product,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionView($id) {
        $productionRequest = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('production_request_header_id', $productionRequest->id);
        $detailsDataProvider = new CActiveDataProvider('ProductionRequestDetail', array(
                    'criteria' => $criteria,
                ));

//		$detailsDataProvider->criteria->with = array(
//			'product:resetScope'=>array(
//				'with'=>array('unit:resetScope'),
//			),
//		);

        $this->render('view', array(
            'productionRequest' => $productionRequest,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $purchaseHeader = $this->loadModel($id);
            if ($purchaseHeader !== null) {
                $purchaseHeader->is_inactive = ActiveRecord::INACTIVE;
                $purchaseHeader->update(array('is_inactive'));

                foreach ($purchaseHeader->purchaseDetails as $purchaseDetail) {
                    $purchaseDetail->is_inactive = ActiveRecord::INACTIVE;
                    $purchaseDetail->update(array('is_inactive'));
                }
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionMemo($id) {

        $productionRequest = $this->loadModel($id);

        $this->render('memo', array(
            'productionRequest' => $productionRequest,
        ));
    }

    public function actionAdmin() {
        $productionRequest = Search::bind(new ProductionRequestHeader('search'), isset($_GET['ProductionRequestHeader']) ? $_GET['ProductionRequestHeader'] : array());
        $dataProvider = $productionRequest->resetScope()->search();

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date_production', $startDate, $endDate);
        }

        $this->render('admin', array(
            'productionRequest' => $productionRequest,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionRequest = $this->instantiate($id);

            $this->loadState($productionRequest);

            if (isset($_POST['ProductId']))
                $productionRequest->addDetail($_POST['ProductId']);

            $this->renderPartial('_detail', array(
                'productionRequest' => $productionRequest,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionRequest = $this->instantiate($id);

            $this->loadState($productionRequest);

            $productionRequest->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'productionRequest' => $productionRequest,
            ));
        }
    }

    public function actionAjaxJsonTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionRequest = $this->instantiate($id);

            $this->loadState($productionRequest);

            $totalQuantity = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $productionRequest->getTotalQuantity()));
            $totalWeight = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $productionRequest->getTotalWeight()));

            echo CJSON::encode(array(
                'totalQuantity' => $totalQuantity,
                'totalWeight' => $totalWeight,
            ));
        }
    }

    public function actionAjaxJsonCodeNumberTaxTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $purchase = $this->instantiate($id);

            $this->loadState($purchase);

            $purchase->generateCodeNumber($purchase->header->branch_id, date('m'), date('y'));
            $codeNumber = CHtml::encode($purchase->header->getCodeNumber(PurchaseHeader::CN_CONSTANT));
            $taxPercentage = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchase->getTaxPercentage()));
            $taxValue = CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchase->getCalculatedTax()));
            $grandTotal = Yii::app()->numberFormatter->format('#,##0', CHtml::value($purchase, 'grandTotal'));

            echo CJSON::encode(array(
                'codeNumber' => $codeNumber,
                'taxPercentage' => $taxPercentage,
                'taxValue' => $taxValue,
                'grandTotal' => $grandTotal,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $productionRequest = new ProductionRequest(new ProductionRequestHeader(), array());
        else {
            $prodoctionRequestHeader = $this->loadModel($id);
            $productionRequest = new ProductionRequest($prodoctionRequestHeader, $prodoctionRequestHeader->productionRequestDetails);
        }

        return $productionRequest;
    }

    public function loadModel($id) {
        $model = ProductionRequestHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($productionRequest) {
        if (isset($_POST['ProductionRequestHeader'])) {
            $productionRequest->header->attributes = $_POST['ProductionRequestHeader'];
        }
        if (isset($_POST['ProductionRequestDetail'])) {
            foreach ($_POST['ProductionRequestDetail'] as $i => $item) {
                if (isset($productionRequest->details[$i]))
                    $productionRequest->details[$i]->attributes = $item;
                else {
                    $detail = new ProductionRequestDetail();
                    $detail->attributes = $item;
                    $productionRequest->details[] = $detail;
                }
            }
            if (count($_POST['ProductionRequestDetail']) < count($productionRequest->details))
                array_splice($productionRequest->details, $i + 1);
        }
        else
            $productionRequest->details = array();
    }

}
