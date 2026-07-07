<?php

class ProductionMaterialController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('productionMaterialCreate')))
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
        $productionMaterial = $this->instantiate(null);
        $productionMaterial->generateCodeNumber(date('m'), date('y'));
        $productionMaterial->header->admin_id = Yii::app()->user->id;

        $productionRequestHeader = Search::bind(new ProductionRequestHeader('search'), isset($_GET['ProductionRequestHeader']) ? $_GET['ProductionRequestHeader'] : array());

//		$customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $productionRequestHeaderDataProvider = $productionRequestHeader->searchByProductionMaterial();
//		$saleHeaderDataProvider->criteria->with = array(
//			'customer',
//		);
//		
//		
//		$saleHeaderDataProvider->criteria->addCondition("customer.company LIKE :company");
//		$saleHeaderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $productionRequestHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($productionMaterial);
            if ($productionMaterial->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $productionMaterial->header->id));
        }

        $this->render('create', array(
            'productionMaterial' => $productionMaterial,
            'productionRequestHeader' => $productionRequestHeader,
            'productionRequestHeaderDataProvider' => $productionRequestHeaderDataProvider,
        ));
    }

    public function actionView($id) {
        $productionMaterial = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('production_material_header_id', $productionMaterial->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('ProductionMaterialDetail', array(
                    'criteria' => $criteria,
                ));

        $this->render('view', array(
            'productionMaterial' => $productionMaterial,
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
            'productionMaterial' => $this->loadModel($id)
        ));
    }

    public function actionAdmin() {
        $productionMaterial = Search::bind(new ProductionMaterialHeader('search'), isset($_GET['ProductionMaterialHeader']) ? $_GET['ProductionMaterialHeader'] : array());

        $productionRequest = Search::bind(new ProductionRequestHeader('search'), isset($_GET['ProductionRequestHeader']) ? $_GET['ProductionRequestHeader'] : array());

        $productionRequestCnOrdinal = isset($_GET['ProductionRequestCnOrdinal']) ? $_GET['ProductionRequestCnOrdinal'] : '';
        $productionRequestCnMonth = isset($_GET['ProductionRequestCnMonth']) ? $_GET['ProductionRequestCnMonth'] : '';
        $productionRequestCnYear = isset($_GET['ProductionRequestCnYear']) ? $_GET['ProductionRequestCnYear'] : '';

        $dataProvider = $productionMaterial->resetScope()->search();
        //$dataProvider = ReceiveHeader::searchByPurchaseOrder($receiveItem, $purchase);

        $dataProvider->criteria->with = array(
            'productionRequestHeader:resetScope'
        );

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'productionRequestHeaderId' => 'productionRequestHeader.id',
        );

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'productionMaterial' => $productionMaterial,
            'dataProvider' => $dataProvider,
            'productionRequest' => $productionRequest,
            'productionRequestCnOrdinal' => $productionRequestCnOrdinal,
            'productionRequestCnMonth' => $productionRequestCnMonth,
            'productionRequestCnYear' => $productionRequestCnYear,
        ));
    }

    public function actionAjaxJsonProductionRequest($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionMaterial = $this->instantiate($id);
            $this->loadState($productionMaterial);

            $productionRequestHeader = ProductionRequestHeader::model()->findByPk($_POST['ProductionMaterialHeader']['production_request_header_id']);

            $object = array(
                'production_request_header_code_number' => ($productionRequestHeader === null) ? '' : $productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT),
                'production_request_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($productionRequestHeader, 'date_production')))),
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $productionMaterial = $this->instantiate($id);
            $this->loadState($productionMaterial);

            if (isset($_POST['ProductionMaterialHeader']['production_request_header_id'])) {
                $productionMaterial->details = array();
                $productionMaterial->addDetail($_POST['ProductionMaterialHeader']['production_request_header_id']);
            }

            $this->renderPartial('_detail', array(
                'productionMaterial' => $productionMaterial,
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
            $productionMaterial = new ProductionMaterial(new ProductionMaterialHeader(), array());
        else {
            $productionMaterialHeader = $this->loadModel($id);
            $productionMaterial = new ProductionMaterial($productionMaterialHeader, $productionMaterialHeader->productionMaterialDetails);
        }

        return $productionMaterial;
    }

    public function loadModel($id) {
        $model = ProductionMaterialHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$productionMaterial) {
        if (isset($_POST['ProductionMaterialHeader'])) {
            $productionMaterial->header->attributes = $_POST['ProductionMaterialHeader'];
        }

        if (isset($_POST['ProductionMaterialDetail'])) {
            foreach ($_POST['ProductionMaterialDetail'] as $i => $item) {
                if (isset($productionMaterial->details[$i]))
                    $productionMaterial->details[$i]->attributes = $item;
                else {
                    $detail = new ProductionMaterialDetail();
                    $detail->attributes = $item;
                    $productionMaterial->details[] = $detail;
                }
            }
            if (count($_POST['ProductionMaterialDetail']) < count($productionMaterial->details))
                array_splice($productionMaterial->details, $i + 1);
        }
        else
            $productionMaterial->details = array();
    }

}

?>
