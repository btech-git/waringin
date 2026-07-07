<?php

class DepositController extends Controller {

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
            if (!(Yii::app()->user->checkAccess('depositCreate')))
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
        $model = DepositHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    public function loadState($deposit) {
        if (isset($_POST['DepositHeader'])) {
            $deposit->header->attributes = $_POST['DepositHeader'];
        }
        if (isset($_POST['DepositDetail'])) {
            foreach ($_POST['DepositDetail'] as $i => $item) {
                if (isset($deposit->details[$i]))
                    $deposit->details[$i]->attributes = $item;
                else {
                    $detail = new DepositDetail();
                    $detail->attributes = $item;
                    $deposit->details[] = $detail;
                }
            }
            if (count($_POST['DepositDetail']) < count($deposit->details))
                array_splice($deposit->details, $i + 1);
        }
        else
            $deposit->details = array();
    }

    public function instantiate($id) {
        if (empty($id))
            $deposit = new Deposit(new DepositHeader(), array());
        else {
            $depositHeader = $this->loadModel($id);
            $deposit = new Deposit($depositHeader, $depositHeader->depositDetails);
        }

        return $deposit;
    }

    public function actionCreate() {
        $deposit = $this->instantiate(null);

        $deposit->header->admin_id = Yii::app()->user->id;


        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->search();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        $deposit->generateCodeNumber(date('m'), date('y'));

        if (isset($_POST['Submit'])) {
            $this->loadState($deposit);
            if ($deposit->save(Yii::app()->db)) {
                Yii::app()->session['DepositMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $deposit->header->id));
            }
        }

        if (isset($_POST['Cancel'])) {
            $this->redirect(array('admin'));
        }

        $this->render('create', array(
            'deposit' => $deposit,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider
        ));
    }

    public function actionView($id) {
        $deposit = $this->loadModel($id);

        $criteria = new CDbCriteria;
        $criteria->compare('deposit_header_id', $deposit->id);
        $detailsDataProvider = new CActiveDataProvider('DepositDetail', array(
                    'criteria' => $criteria,
                ));

        $this->render('view', array(
            'deposit' => $deposit,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        $deposit = $this->loadModel($id);

        $this->render('memo', array(
            'deposit' => $deposit,
        ));
    }

    public function actionAdmin() {
        $deposit = Search::bind(new DepositHeader('search'), isset($_GET['DepositHeader']) ? $_GET['DepositHeader'] : array());

//		$cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
//		$deposit->normalizeCnMonthBy($cnMonth);

        $dataProvider = $deposit->search();
        $dataProvider->criteria->with = array(
            'account:resetScope',
            'branch:resetScope',
        );

        $this->render('admin', array(
            'deposit' => $deposit,
            'dataProvider' => $dataProvider,
//			'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionUpdate($id) {
        $deposit = $this->instantiate($id);

        $deposit->header->admin_id = 1; //Yii::app()->user->id;

        $account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
        $accountDataProvider = $account->search();
        $accountDataProvider->criteria->with = array(
            'with' => 'accountCategory:resetScope'
        );

        if (isset($_POST['Submit'])) {
            $this->loadState($deposit);
            if ($deposit->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $deposit->header->id));
        }

        if (isset($_POST['Cancel'])) {
            $this->redirect(array('admin'));
        }

        $this->render('update', array(
            'deposit' => $deposit,
            'account' => $account,
            'accountDataProvider' => $accountDataProvider
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $depositHeader = $this->loadModel($id);
            if ($depositHeader !== null) {
                $depositHeader->is_inactive = !$depositHeader->is_inactive;
                $depositHeader->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxHtmlAddDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $deposit = $this->instantiate($id);
            $this->loadState($deposit);

            $accountId = isset($_POST['AccountId']) ? $_POST['AccountId'] : '';
            if (!empty($accountId))
                $deposit->addDetail($accountId);

            $this->renderPartial('_detail', array(
                'deposit' => $deposit,
            ));
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $deposit = $this->instantiate($id);

            $this->loadState($deposit);

            $deposit->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'deposit' => $deposit,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $deposit = $this->instantiate($id);

            $this->loadState($deposit);

            $object = array(
                'amount' => Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($deposit->details[$index], 'amount')),
                'total' => Yii::app()->numberFormatter->format('#,##0.00', $deposit->total),
            );

            echo CJSON::encode($object);
        }
    }

}