<?php

class ProductionReceiveController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('productionReceiveCreate')))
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
        $productionReceive = $this->instantiate(null);
        $productionReceive->generateCodeNumber(date('m'), date('y'));
        $productionReceive->header->admin_id = Yii::app()->user->id;

        $productionRequestHeader = Search::bind(new ProductionRequestHeader('search'), isset($_GET['ProductionRequestHeader']) ? $_GET['ProductionRequestHeader'] : array());

        $dataProvider = $productionRequestHeader->searchByProductionReceive();

        $item = Search::bind(new Item('search'), isset($_GET['Item']) ? $_GET['Item'] : '');
        $itemDataProvider = $item->search();
        $itemDataProvider->criteria->addSearchCondition('t.name', $item->name);

        if (isset($_POST['Submit'])) {
            $this->loadState($productionReceive);

            if ($productionReceive->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $productionReceive->header->id));
        }

        $this->render('create', array(
            'productionReceive' => $productionReceive,
            'productionRequestHeader' => $productionRequestHeader,
            'dataProvider' => $dataProvider,
            'item' => $item,
            'itemDataProvider' => $itemDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $productionReceive = $this->instantiate($id);

        $productionRequestHeader = Search::bind(new ProductionRequestHeader('search'), isset($_GET['ProductionRequestHeader']) ? $_GET['ProductionRequestHeader'] : array());
        $dataProvider = $productionRequestHeader->searchByProductionReceive();

        $item = Search::bind(new Item('search'), isset($_GET['Item']) ? $_GET['Item'] : '');
        $itemDataProvider = $item->search();
        $itemDataProvider->criteria->addSearchCondition('t.name', $item->name);


        if (isset($_POST['Submit'])) {
            $this->loadState($productionReceive);

            if ($productionReceive->save(Yii::app()->db)) {
                $this->redirect(array('view', 'id' => $productionReceive->header->id));
            }
        }

        $this->render('update', array(
            'productionReceive' => $productionReceive,
            'productionRequestHeader' => $productionRequestHeader,
            'dataProvider' => $dataProvider,
            'item' => $item,
            'itemDataProvider' => $itemDataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $receive = $this->loadModel($id);
            if ($receive !== null) {
                $receive->is_inactive = ActiveRecord::INACTIVE;
                $receive->update(array('is_inactive'));

                foreach ($receive->receiveDetails as $receiveDetail) {
                    $receiveDetail->is_inactive = ActiveRecord::INACTIVE;
                    $receiveDetail->update(array('is_inactive'));
                }
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionView($id) {
        $productionReceive = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('production_receive_header_id', $productionReceive->id);
        $detailsDataProvider = new CActiveDataProvider('ProductionReceiveDetail', array(
                    'criteria' => $criteria,
                ));

        $this->render('view', array(
            'productionReceive' => $productionReceive,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {

        $productionReceive = $this->loadModel($id);

        $this->render('memo', array(
            'productionReceive' => $productionReceive,
        ));
    }

    public function actionAdmin() {
        $productionReceive = Search::bind(new ProductionReceiveHeader('search'), isset($_GET['ProductionReceiveHeader']) ? $_GET['ProductionReceiveHeader'] : array());

        $employeeName = (isset($_GET['Employee'])) ? $_GET['Employee'] : '';

        $dataProvider = $productionReceive->search();
        $dataProvider->criteria->with = array(
            'employee:resetScope'
        );

        $dataProvider->criteria->compare('employee.name', $employeeName, TRUE);

        $this->render('admin', array(
            'productionReceive' => $productionReceive,
            'dataProvider' => $dataProvider,
            'employeeName' => $employeeName,
        ));
    }

//	public function actionAjaxHtmlAddDetail($id)
//	{
//		if (Yii::app()->request->isAjaxRequest)
//		{
//			$productionReceive = $this->instantiate($id);
//			$this->loadState($productionReceive);
//
//			$itemId = isset($_POST['ItemId']) ? $_POST['ItemId'] : '';
//			$productionReceive->addDetail($itemId);
//
//			$this->renderPartial('_detail', array(
//				'productionReceive' => $productionReceive
//			));
//		}
//	}

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionReceive = $this->instantiate($id);
            $this->loadState($productionReceive);

            if (isset($_POST['ItemId']))
                $productionReceive->addDetail($_POST['ItemId']);

            $this->renderPartial('_detail', array(
                'productionReceive' => $productionReceive,
            ));
        }
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionReceive = $this->instantiate($id);

            $this->loadState($productionReceive);

            $productionReceive->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'productionReceive' => $productionReceive,
            ));
        }
    }

    public function actionAjaxJsonProductionRequest($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionReceive = $this->instantiate($id);
            $this->loadState($productionReceive);

            $productionRequest = ProductionRequestHeader::model()->findByPk($_POST['ProductionReceiveHeader']['production_request_header_id']);

            $object = array(
                'production_request_header_codeNumber' => $productionRequest->getCodeNumber(ProductionRequestHeader::CN_CONSTANT),
                'production_request_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($productionRequest, 'date_production')))),
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionReceive = $this->instantiate($id);

            $this->loadState($productionReceive);

            $totalQuantity = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $productionReceive->getTotalQuantity()));
            $totalWeight = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $productionReceive->getTotalWeight()));

            echo CJSON::encode(array(
                'totalQuantity' => $totalQuantity,
                'totalWeight' => $totalWeight,
            ));
        }
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionReceive = $this->instantiate($id);

            $this->loadState($productionReceive);

            if (!isset($_POST['ProductionReceiveHeader']['production_request_header_id']))
                $productionReceive->details = array();

            if (isset($_POST['ProductionReceiveHeader']['production_request_header_id']))
                $productionReceive->addDetail($_POST['ProductionReceiveHeader']['production_request_header_id']);

            $this->renderPartial('_detail', array(
                'productionReceive' => $productionReceive,
            ));
        }
    }

    public function actionAjaxJsonCodeNumber($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);

            $this->loadState($receive);

            $receive->generateCodeNumber($receive->header->branch_id, date('m'), date('y'));
            $codeNumber = CHtml::encode($receive->header->getCodeNumber(ReceiveHeader::CN_CONSTANT));

            echo CJSON::encode(array(
                'codeNumber' => $codeNumber,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $productionReceive = new ProductionReceive(new ProductionReceiveHeader(), array());
        else {
            $productionReceiveHeader = $this->loadModel($id);
            $productionReceive = new ProductionReceive($productionReceiveHeader, $productionReceiveHeader->productionReceiveDetails);
        }

        return $productionReceive;
    }

    public function loadModel($id) {
        $model = ProductionReceiveHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($productionReceive) {
        if (isset($_POST['ProductionReceiveHeader'])) {
            $productionReceive->header->attributes = $_POST['ProductionReceiveHeader'];
        }
        if (isset($_POST['ProductionReceiveDetail'])) {
            foreach ($_POST['ProductionReceiveDetail'] as $i => $item) {
                if (isset($productionReceive->details[$i]))
                    $productionReceive->details[$i]->attributes = $item;
                else {
                    $detail = new ProductionReceiveDetail();
                    $detail->attributes = $item;
                    $productionReceive->details[] = $detail;
                }
            }
            if (count($_POST['ProductionReceiveDetail']) < count($productionReceive->details))
                array_splice($productionReceive->details, $i + 1);
        }
        else
            $productionReceive->details = array();
    }

}
