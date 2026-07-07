<?php

class PressController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('pressCreate')))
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

    public function instantiate($id) {
        if (empty($id)) {
            $press = new PressComponent(new PressHeader(), array());
        } else {
            $pressHeader = $this->loadModel($id);
            $press = new PressComponent($pressHeader, $pressHeader->pressDetailProducts);
        }

        return $press;
    }

    public function loadModel($id) {
        $model = PressHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($press) {
        if (isset($_POST['PressHeader'])) {
            $press->header->attributes = $_POST['PressHeader'];
        }

        //detail product
        if (isset($_POST['PressDetailProduct'])) {
            foreach ($_POST['PressDetailProduct'] as $i => $item) {
                if (isset($press->details[$i]))
                    $press->details[$i]->attributes = $item;
                else {
                    $detail = new PressDetailProduct();
                    $detail->attributes = $item;
                    $press->details[] = $detail;
                }
            }
            if (count($_POST['PressDetailProduct']) < count($press->details))
                array_splice($press->details, $i + 1);
        }
        else
            $press->details = array();
    }

    public function actionCreate() {
        $press = $this->instantiate(null);
        $press->generateCodeNumber(date('m'), date('y'));
        $press->header->admin_id = Yii::app()->user->id;

        $classifyHeader = Search::bind(new ClassifyHeader('search'), isset($_GET['ClassifyHeader']) ? $_GET['ClassifyHeader'] : array());
        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $classifyHeaderDataProvider = $classifyHeader->searchForPress();
        $classifyHeaderDataProvider->criteria->with = array(
            'receiveHeader' => array(
                'with' => array(
                    'purchaseHeader' => array(
                        'with' => array('supplier')
                    )
                )
            ),
        );

        $classifyHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $classifyHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";

        if (isset($_POST['Submit'])) {
            $this->loadState($press);
            if ($press->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $press->header->id));
        }
        $this->render('create', array(
            'press' => $press,
            'classifyHeader' => $classifyHeader,
            'classifyHeaderDataProvider' => $classifyHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
            'purchaseHeader' => $purchaseHeader
        ));
    }

    public function actionUpdate($id) {
        $press = $this->instantiate($id);

        $classifyHeader = Search::bind(new ClassifyHeader('search'), isset($_GET['ClassifyHeader']) ? $_GET['ClassifyHeader'] : array());
        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());
        $supplierCompany = isset($_GET['SupplierCompany']) ? $_GET['SupplierCompany'] : '';

        $classifyHeaderDataProvider = $classifyHeader->search();
        $classifyHeaderDataProvider->criteria->with = array(
            'receiveHeader' => array(
                'with' => array(
                    'purchaseHeader' => array(
                        'with' => array('supplier')
                    )
                )
            ),
        );

        $classifyHeaderDataProvider->criteria->addCondition("supplier.company LIKE :company");
        $classifyHeaderDataProvider->criteria->params[':company'] = "%{$supplierCompany}%";


        if (isset($_POST['Submit'])) {
            $this->loadState($press);
            if ($press->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $press->header->id));
        }

        $this->render('update', array(
            'press' => $press,
            'classifyHeader' => $classifyHeader,
            'classifyHeaderDataProvider' => $classifyHeaderDataProvider,
            'supplierCompany' => $supplierCompany,
            'purchaseHeader' => $purchaseHeader
        ));
    }

    public function actionView($id) {
        $press = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('press_header_id', $press->id);
        $criteria->compare('t.is_inactive', 0);

        $detailProductsDataProvider = new CActiveDataProvider('PressDetailProduct', array(
                    'criteria' => $criteria,
                ));

        $this->render('view', array(
            'press' => $press,
            'detailProductsDataProvider' => $detailProductsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $this->render('memo', array(
            'press' => $this->loadModel($id)
        ));
    }

    public function actionAdmin() {
        $press = Search::bind(new PressHeader('search'), isset($_GET['PressHeader']) ? $_GET['PressHeader'] : array());

        $dataProvider = $press->resetScope()->search();

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $this->render('admin', array(
            'press' => $press,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionAjaxJsonClassify($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $press = $this->instantiate($id);
            $this->loadState($press);

            $classifyHeader = ClassifyHeader::model()->findByPk($_POST['PressHeader']['classify_header_id']);

            $object = array(
                'classify_header_code_number' => ($classifyHeader === null) ? '' : $classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT),
                'classify_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($classifyHeader, 'date')))),
                'supplier_company' => $classifyHeader->receiveHeader->purchaseHeader->supplier->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxJsonTotal($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $press = $this->instantiate($id);
            $this->loadState($press);

            $object = array(
                'total_quantity' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($press, 'totalQuantity'))),
                'total_weight' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($press, 'totalWeight')))
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $press = $this->instantiate($id);
            $this->loadState($press);

            if (isset($_POST['PressHeader']['classify_header_id']))
                $press->addDetail($_POST['PressHeader']['classify_header_id']);

            $this->renderPartial('_detail', array(
                'press' => $press,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetailProduct($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $press = $this->instantiate($id);
            $this->loadState($press);

            $press->removeDetailProductAt($index);

            $this->renderPartial('_detailProduct', array(
                'press' => $press,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetailClassify($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $press = $this->instantiate($id);
            $this->loadState($press);

            $press->removeDetailClassifyAt($index);

            $this->renderPartial('_detailClassify', array(
                'press' => $press,
            ));
        }
    }

//	public function actionAjaxJsonTotal($id, $index)
//	{
//		if (Yii::app()->request->isAjaxRequest)
//		{
//			$press = $this->instantiate($id);
//			$this->loadState($press);
//
//			$object = array(
//				'totalWeightClassify' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($press, 'totalWeightClassify'))),
//				'totalWeightProduct' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($press, 'totalWeightProduct'))),
//				'totalQuantityProduct' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($press, 'totalQuantityProduct'))),
//			);
//			
//			echo CJSON::encode($object);
//		}
//	}
}