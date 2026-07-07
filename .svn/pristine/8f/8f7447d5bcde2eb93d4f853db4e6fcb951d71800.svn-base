<?php

class SaleReturnController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('saleReturnCreate')))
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
        $saleReturn = $this->instantiate(null);
        $saleReturn->generateCodeNumber(date('m'), date('y'));
        $saleReturn->header->admin_id = Yii::app()->user->id;

        $saleHeader = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());

        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $saleHeaderDataProvider = $saleHeader->searchBySaleReturn();
        $saleHeaderDataProvider->criteria->with = array(
            'customer',
        );


        $saleHeaderDataProvider->criteria->addCondition("customer.company LIKE :company");
        $saleHeaderDataProvider->criteria->params[':company'] = "%{$customerCompany}%";

        $saleHeaderDataProvider->criteria->order = 't.id DESC';

        if (isset($_POST['Submit'])) {
            $this->loadState($saleReturn);
            if ($saleReturn->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleReturn->header->id));
        }

        $this->render('create', array(
            'saleReturn' => $saleReturn,
            'saleHeader' => $saleHeader,
            'saleHeaderDataProvider' => $saleHeaderDataProvider,
            'customerCompany' => $customerCompany,
        ));
    }

    public function actionView($id) {
        $saleReturn = $this->loadModel($id);

        $customer = $saleReturn->saleHeader->customer(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_return_header_id', $saleReturn->id);
        $criteria->compare('t.is_inactive', 0);
        $detailsDataProvider = new CActiveDataProvider('SaleReturnDetail', array(
                    'criteria' => $criteria,
                ));


        $this->render('view', array(
            'saleReturn' => $saleReturn,
            'customer' => $customer,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $saleReturn = $this->instantiate($id);

        if (isset($_POST['Submit'])) {
            $this->loadState($saleReturn);
            if ($saleReturn->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $saleReturn->header->id));
        }

        $this->render('update', array(
            'saleReturn' => $saleReturn
        ));
    }

    public function actionAdmin() {
        $saleReturn = Search::bind(new SaleReturnHeader('search'), isset($_GET['SaleReturnHeader']) ? $_GET['SaleReturnHeader'] : array());
        $customerCompany = isset($_GET['CustomerCompany']) ? $_GET['CustomerCompany'] : '';

        $sale = Search::bind(new SaleHeader('search'), isset($_GET['SaleHeader']) ? $_GET['SaleHeader'] : array());

        $saleCnOrdinal = isset($_GET['SaleCnOrdinal']) ? $_GET['SaleCnOrdinal'] : '';
        $saleCnMonth = isset($_GET['SaleCnMonth']) ? $_GET['SaleCnMonth'] : '';
        $saleCnYear = isset($_GET['SaleCnYear']) ? $_GET['SaleCnYear'] : '';

        $dataProvider = $saleReturn->search();

        $dataProvider->criteria->with = array(
            'saleHeader:resetScope' => array(
                'with' => array(
                    'customer:resetScope',
                ),
            ),
        );

        $dataProvider->sort->attributes = array(
            'id' => 't.id',
            'date' => 't.date',
            'saleHeaderId' => 'saleHeader.id',
            'customerCompanyName' => 'customer.company',
        );

//		$dataProvider->criteria->compare('saleHeader.cn_ordinal', $saleCnOrdinal);
//		$dataProvider->criteria->compare('saleHeader.cn_month', $saleCnMonth);
//		$dataProvider->criteria->compare('saleHeader.cn_year', $saleCnYear);
//		$dataProvider->criteria->addCondition("customer.company LIKE :customer");
//		$dataProvider->criteria->params[':company'] = "%{$customerCompany}%";


        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';

        if ($startDate != '' || $endDate != '') {
            $startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
            $endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;

            $dataProvider->criteria->addBetweenCondition('t.date', $startDate, $endDate);
        }

        $dataProvider->criteria->order = 't.id DESC';

        $this->render('admin', array(
            'saleReturn' => $saleReturn,
            'dataProvider' => $dataProvider,
            'customerCompany' => $customerCompany,
            'sale' => $sale,
            'saleCnOrdinal' => $saleCnOrdinal,
            'saleCnMonth' => $saleCnMonth,
            'saleCnYear' => $saleCnYear,
        ));
    }

    public function actionAjaxJsonSale($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);
            $this->loadState($saleReturn);

            $saleHeader = SaleHeader::model()->findByPk($_POST['SaleReturnHeader']['sale_header_id']);

            $object = array(
                'sale_header_code_number' => ($saleHeader === null) ? '' : $saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT),
                'sale_header_date' => CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleHeader, 'date')))),
                'customer_company' => $saleHeader->customer->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);
            $this->loadState($saleReturn);

            if (isset($_POST['SaleReturnHeader']['sale_header_id']))
                $saleReturn->addDetail($_POST['SaleReturnHeader']['sale_header_id']);

            $this->renderPartial('_detail', array(
                'saleReturn' => $saleReturn,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReturn = $this->instantiate($id);
            $this->loadState($saleReturn);

            $object = array(
                'total' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleReturn->details[$index], 'total'))),
                'subTotal' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleReturn->getSubTotal())),
            );

            echo CJSON::encode($object);
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $saleReturn = new SaleReturnComponent(new SaleReturnHeader(), array());
        else {
            $saleReturnHeader = $this->loadModel($id);
            $saleReturn = new SaleReturnComponent($saleReturnHeader, $saleReturnHeader->saleReturnDetails);
        }

        return $saleReturn;
    }

    public function loadModel($id) {
        $model = SaleReturnHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState(&$saleReturn) {
        if (isset($_POST['SaleReturnHeader'])) {
            $saleReturn->header->attributes = $_POST['SaleReturnHeader'];
        }

        if (isset($_POST['SaleReturnDetail'])) {
            foreach ($_POST['SaleReturnDetail'] as $i => $item) {
                if (isset($saleReturn->details[$i]))
                    $saleReturn->details[$i]->attributes = $item;
                else {
                    $detail = new SaleReturnDetail();
                    $detail->attributes = $item;
                    $saleReturn->details[] = $detail;
                }
            }
            if (count($_POST['SaleReturnDetail']) < count($saleReturn->details))
                array_splice($saleReturn->details, $i + 1);
        }
        else
            $saleReturn->details = array();
    }

}

?>
