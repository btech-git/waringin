<?php

class ClassifyController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' 
            || $filterChain->action->id === 'create' 
            || $filterChain->action->id === 'admin'
        ) {
            if (!(Yii::app()->user->checkAccess('classifyCreate')))
                $this->redirect(array('/site/login'));
        }

        if ($filterChain->action->id === 'update') {
            if (!(Yii::app()->user->checkAccess('administrator')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $classify = $this->instantiate(null);
        $classify->addDetails();
        $classify->addWastes();

        $classify->generateCodeNumber(date('m'), date('y'));
        $classify->header->admin_id = Yii::app()->user->id;

        $receiveHeader = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());

        $receiveHeaderDataProvider = $receiveHeader->searchByClassify();
        $receiveHeaderDataProvider->criteria->with = array(
            'purchaseHeader' => array(
                'with' => array(
                    'supplier',
                )
            )
        );

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $receiveHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $receiveHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $receiveHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($classify);
            if ($classify->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $classify->header->id));
        }

        $this->render('create', array(
            'classify' => $classify,
            'receiveHeader' => $receiveHeader,
            'receiveHeaderDataProvider' => $receiveHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionUpdate($id) {
        $classify = $this->instantiate($id);

        $receiveHeader = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());

        $receiveHeaderDataProvider = $receiveHeader->searchByClassify();
        $receiveHeaderDataProvider->criteria->with = array(
            'purchaseHeader' => array(
                'with' => array(
                    'supplier',
                )
            )
        );

        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $receiveHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $receiveHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        $receiveHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($classify);
            if ($classify->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $classify->header->id));
        }

        $this->render('update', array(
            'classify' => $classify,
            'receiveHeader' => $receiveHeader,
            'receiveHeaderDataProvider' => $receiveHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
        ));
    }

    public function actionView($id) {
        $classify = $this->loadModel($id);

        $supplier = $classify->receiveHeader->purchaseHeader->supplier(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('classify_header_id', $classify->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('ClassifyDetail', array(
                    'criteria' => $criteria,
                    'pagination' => FALSE
                ));

        $wastesDataProvider = new CActiveDataProvider('ClassifyWaste', array(
                    'criteria' => $criteria,
                    'pagination' => FALSE
                ));


        $this->render('view', array(
            'classify' => $classify,
            'supplier' => $supplier,
            'detailsDataProvider' => $detailsDataProvider,
            'wastesDataProvider' => $wastesDataProvider,
        ));
    }

    public function actionAdmin() {
        $classify = Search::bind(new ClassifyHeader('search'), isset($_GET['ClassifyHeader']) ? $_GET['ClassifyHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';
        $receive = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());

        $receiveCnOrdinal = isset($_GET['ReceiveCnOrdinal']) ? $_GET['ReceiveCnOrdinal'] : '';
        $receiveCnMonth = isset($_GET['ReceiveCnMonth']) ? $_GET['ReceiveCnMonth'] : '';
        $receiveCnYear = isset($_GET['ReceiveCnYear']) ? $_GET['ReceiveCnYear'] : '';

        $dataProvider = $classify->resetScope()->search();
        //$dataProvider = ReceiveHeader::searchByPurchaseOrder($receive, $purchase);

        $dataProvider->criteria->with = array(
            'receiveHeader:resetScope' => array(
                'with' => array(
                    'purchaseHeader' => array(
                        'with' => array(
                            'supplier:resetScope',
                        )
                    )
                ),
            ),
        );

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'receiveHeaderId' => 'receiveHeader.id',
            'supplierCompanyName' => 'supplier.company',
        );

        $dataProvider->criteria->compare('receiveHeader.cn_ordinal', $receiveCnOrdinal);
        $dataProvider->criteria->compare('receiveHeader.cn_month', $receiveCnMonth);
        $dataProvider->criteria->compare('receiveHeader.cn_year', $receiveCnYear);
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
            'classify' => $classify,
            'dataProvider' => $dataProvider,
            'supplierCompany' => $supplierCompany,
            'receive' => $receive,
            'receiveCnOrdinal' => $receiveCnOrdinal,
            'receiveCnMonth' => $receiveCnMonth,
            'receiveCnYear' => $receiveCnYear,
        ));
    }

    public function actionAjaxJsonReceive($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $classify = $this->instantiate($id);
            $this->loadState($classify);

            $receiveHeader = ReceiveHeader::model()->findByPk($_POST['ClassifyHeader']['receive_header_id']);

            $object = array(
                'receive_header_code_number' => ($receiveHeader === null) ? '' : $receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT),
                'receive_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($receiveHeader, 'date')))),
                'supplier_company' => CHtml::value($receiveHeader, 'purchaseHeader.supplier.company'),
                'totalReceive' => Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($receiveHeader, 'total'))
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotalWeightWaste($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $classify = $this->instantiate($id);
            $this->loadState($classify);

            $object = array(
                'totalWaste' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'totalWeightDetailWaste'))),
                'grandTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'grandTotal'))),
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotalWeightDetail($id, $productCategoryIdTop) {
        if (Yii::app()->request->isAjaxRequest) {
            $classify = $this->instantiate($id);
            $this->loadState($classify);

            $object = array(
                'totalWeight' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $classify->getTotalPurchaseDetailWeight($productCategoryIdTop))),
                'grandTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'grandTotal'))),
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlShowReceive($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $classify = $this->instantiate($id);
            $this->loadState($classify);

            if (isset($_POST['ClassifyHeader']['receive_header_id']))
                $classify->addDetailsByReceive($_POST['ClassifyHeader']['receive_header_id']);

            $this->renderPartial('_detail', array(
                'classify' => $classify,
            ));
        }
    }

    public function actionAjaxHtmlShowWaste($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $classify = $this->instantiate($id);
            $this->loadState($classify);

            if (isset($_POST['ClassifyHeader']['receive_header_id']))
                $classify->addWastesByReceive($_POST['ClassifyHeader']['receive_header_id']);

            $this->renderPartial('_detail_waste', array(
                'classify' => $classify,
            ));
        }
    }

    public function actionAjaxHtmlShowTotalDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $classify = $this->instantiate($id);
            $this->loadState($classify);

            if (isset($_POST['ClassifyHeader']['receive_header_id']))
                $classify->addDetailsByReceive($_POST['ClassifyHeader']['receive_header_id']);

            $this->renderPartial('_totalDetail', array(
                'classify' => $classify,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $classify = new Classify(new ClassifyHeader(), array(), array());
        else {
            $classifyHeader = $this->loadModel($id);
            $classify = new Classify($classifyHeader, $classifyHeader->classifyDetails, $classifyHeader->classifyWastes);
        }

        return $classify;
    }

    public function loadModel($id) {
        $model = ClassifyHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$classify) {
        if (isset($_POST['ClassifyHeader'])) {
            $classify->header->attributes = $_POST['ClassifyHeader'];
        }

        if (isset($_POST['ClassifyDetail'])) {
            foreach ($_POST['ClassifyDetail'] as $i => $item) {
                if (isset($classify->details[$i]))
                    $classify->details[$i]->attributes = $item;
                else {
                    $detail = new ClassifyDetail();
                    $detail->attributes = $item;
                    $classify->details[] = $detail;
                }
            }
            if (count($_POST['ClassifyDetail']) < count($classify->details))
                array_splice($classify->details, $i + 1);
        }
        else
            $classify->details = array();

        if (isset($_POST['ClassifyWaste'])) {
            foreach ($_POST['ClassifyWaste'] as $i => $item) {
                if (isset($classify->wastes[$i]))
                    $classify->wastes[$i]->attributes = $item;
                else {
                    $detail = new ClassifyWaste();
                    $detail->attributes = $item;
                    $classify->wastes[] = $detail;
                }
            }
            if (count($_POST['ClassifyWaste']) < count($classify->wastes))
                array_splice($classify->wastes, $i + 1);
        }
        else
            $classify->wastes = array();
    }

}

?>
