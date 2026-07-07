<?php

class ExpenseController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('expenseCreate')))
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
        $model = ExpenseHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($expense) {
        if (isset($_POST['ExpenseHeader'])) {
            $expense->header->attributes = $_POST['ExpenseHeader'];
        }
        if (isset($_POST['ExpenseDetail'])) {
            foreach ($_POST['ExpenseDetail'] as $i => $item) {
                if (isset($expense->details[$i]))
                    $expense->details[$i]->attributes = $item;
                else {
                    $detail = new ExpenseDetail();
                    $detail->attributes = $item;
                    $expense->details[] = $detail;
                }
            }
            if (count($_POST['ExpenseDetail']) < count($expense->details))
                array_splice($expense->details, $i + 1);
        }
        else
            $expense->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $expense = new Expense(new ExpenseHeader(), array());
        else {
            $expenseHeader = $this->loadModel($id);
            $expense = new Expense($expenseHeader, $expenseHeader->expenseDetails);
        }

        return $expense;
    }

    public function actionCreate() {
        $expense = $this->instantiate(null);

        $expense->header->admin_id = Yii::app()->user->id;
        $expense->generateCodeNumber(date('m'), date('y'));

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->search();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );


        if (isset($_POST['Submit'])) {
            $this->loadState($expense);
            if ($expense->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $expense->header->id));
        }

        $this->render('create', array(
            'expense' => $expense,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider
        ));
    }

    public function actionView($id) {
        $expense = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('expense_header_id', $expense->id);
        $detailsDataProvider = new CActiveDataProvider('ExpenseDetail', array(
                    'criteria' => $criteria,
                ));

        $this->render('view', array(
            'expense' => $expense,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $expense = $this->loadModel($id);

        $this->render('memo', array(
            'expense' => $expense,
        ));
    }

    public function actionAdmin() {
        $expense = Search::bind(new ExpenseHeader('search'), isset($_GET['ExpenseHeader']) ? $_GET['ExpenseHeader'] : array());

        $dataProvider = $expense->search();
        $dataProvider->criteria->with = array(
            'account:resetScope',
            'customer:resetScope',
            'branch:resetScope',
        );

        $this->render('admin', array(
            'expense' => $expense,
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionUpdate($id) {
        $expense = $this->instantiate($id);

        $expense->header->admin_id = 1; //Yii::app()->user->id;

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->search();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );


        if (isset($_POST['Submit'])) {
            $this->loadState($expense);
            if ($expense->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $expense->header->id));
        }

        $this->render('update', array(
            'expense' => $expense,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $expenseHeader = ExpenseHeader::model()->resetScope()->findByPk($id);
            if ($expenseHeader !== null) {
                $expenseHeader->is_inactive = !$expenseHeader->is_inactive;
                $expenseHeader->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);

            $this->loadState($expense);

            $accountId = isset($_POST['AccountId']) ? $_POST['AccountId'] : '';

            if (!empty($accountId))
                $expense->addDetail($accountId);

            $this->renderPartial('_detail', array(
                'expense' => $expense,
            ));
        }
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['ExpenseHeader']['customer_id'])) ? $_POST['ExpenseHeader']['customer_id'] : '';

            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
                'customer_company' => CHtml::value($customer, 'company'),
                'customer_address' => CHtml::value($customer, 'address'),
                'customer_city' => CHtml::value($customer, 'city'),
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);

            $this->loadState($expense);

            $expense->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'expense' => $expense,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $expense = $this->instantiate($id);

            $this->loadState($expense);

            $object = array(
                'amount' => Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($expense->details[$index], 'amount')),
                'total' => Yii::app()->numberFormatter->format('#,##0.00', $expense->total),
            );

            echo CJSON::encode($object);
        }
    }

}