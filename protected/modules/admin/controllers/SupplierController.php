<?php

class SupplierController extends CrudController
{
	public $layout = '//layouts/column2';

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view'
                || $filterChain->action->id === 'create'
                || $filterChain->action->id === 'memo'
                || $filterChain->action->id === 'update'
                || $filterChain->action->id === 'admin'
                || $filterChain->action->id === 'delete'
                || $filterChain->action->id === 'index'
                || $filterChain->action->id === 'view') {
            if (!(Yii::app()->user->checkAccess('master')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

	public function actionView($id)
	{
		$this->render('view', array(
			'model'=>$this->loadModel($id),
		));
	}

	public function actionCreate()
	{
		$model = new Supplier;
                $model->date_created = date("Y-m-d");
		$model->supplier_type = 2;

		if (isset($_POST['Supplier']))
		{
			$model->attributes = $_POST['Supplier'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('create', array(
			'model'=>$model,
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		if (isset($_POST['Supplier']))
		{
			$model->attributes = $_POST['Supplier'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
		));
	}

	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			$this->loadModel($id)->delete();

			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('Supplier');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new Supplier('search');
		$model->unsetAttributes();
		
		if (isset($_GET['Supplier']))
			$model->attributes = $_GET['Supplier'];
		
		$dataProvider = $model->searchForAdminProduct();

		$this->render('admin', array(
			'model'=>$model,
			'dataProvider' => $dataProvider,
		));
	}

	public function loadModel($id)
	{
		$model = Supplier::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
}
