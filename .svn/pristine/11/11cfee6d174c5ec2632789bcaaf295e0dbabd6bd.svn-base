<?php

class ProductCategoryController extends CrudController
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
		$model = new ProductCategory;

		if (isset($_POST['ProductCategory']))
		{
			$model->attributes = $_POST['ProductCategory'];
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

		if (isset($_POST['ProductCategory']))
		{
			$model->attributes = $_POST['ProductCategory'];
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
		$dataProvider = new CActiveDataProvider('ProductCategory');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new ProductCategory('searchForAdmin');
		$model->unsetAttributes();
//		if (isset($_GET['ProductCategory']))
//			$model->attributes = $_GET['ProductCategory'];
//		
//		$model->productCategoryId = isset($_GET['ProductCategory']['productCategoryId']) ? $_GET['ProductCategory']['productCategoryId'] : '';

		$dataProvider = $model->searchForAdmin();
//		$dataProvider->criteria->with = array(
//			'productCategory:resetScope' => array(
//			),
//		);
		
//		$dataProvider->criteria->order = "t.name ASC";
		
//		$dataProvider->sort->attributes = array(
//			'product_category_id' => 'productCategory.name',
//		);
		
		$this->render('admin', array(
			'model'=>$model,
			'dataProvider'=>$dataProvider,

		));
	}

	public function loadModel($id)
	{
		$model = ProductCategory::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	public function actionUpdatePrice($id) {
		$model = ProductCategory::model()->findByPk($id);

		$dbTransaction = Yii::app()->db->beginTransaction();
		try {
			$valid = TRUE;
			
			foreach ($model->productsFromTop as $product) {
				$product->purchase_price = $model->purchase_price;
				$valid = $valid && $product->update();
			}

			if ($valid) {
				$dbTransaction->commit();
				Yii::app()->user->setFlash('message', 'Update Price Successful');
				$this->redirect(array('view', 'id' => $id));
			}

			else {
				$dbTransaction->rollback();
				Yii::app()->user->setFlash('message', 'Update Failed');
				$this->redirect(array('view', 'id' => $id));
			}

		}
		catch (Exception $e) {
			$dbTransaction->rollback();
			Yii::app()->user->setFlash('message', $e->getMessage());
			$this->redirect(array('view', 'id' => $id));
		}
	}
}
