<?php

class ProductSupplierController extends CrudController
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
		$model = new ProductSupplier;
		
		$supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array( ));
		$product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array( ));
		
		if (isset($_POST['ProductSupplier']))
		{
			$model->attributes = $_POST['ProductSupplier'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('create', array(
			'model'=>$model,
			'supplier' => $supplier,
			'product' => $product
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);
		
		$supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array( ));
		$product = Search::bind(new Product('search'), isset($_GET['Product']) ? $_GET['Product'] : array( ));
		
		
		if (isset($_POST['ProductSupplier']))
		{
			$model->attributes = $_POST['ProductSupplier'];
			if ($model->save())
				$this->redirect(array('view', 'id'=>$model->id));
		}

		$this->render('update', array(
			'model'=>$model,
			'supplier' => $supplier,
			'product' => $product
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
		$dataProvider = new CActiveDataProvider('ProductSupplier');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new ProductSupplier('search');
		$model->unsetAttributes();
		if (isset($_GET['ProductSupplier']))
			$model->attributes = $_GET['ProductSupplier'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = ProductSupplier::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	public function actionAjaxJsonSupplier()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$supplierId = (isset($_POST['ProductSupplier']['supplier_id'])) ? $_POST['ProductSupplier']['supplier_id'] : '';

			$supplier = Supplier::model()->findByPk($supplierId);

			$object = array(
				'supplier_id' => CHtml::value($supplier, 'id'),
				'supplier_name' => CHtml::value($supplier, 'name'),
				'supplier_company' => CHtml::value($supplier, 'company'),
				'supplier_address' => CHtml::value($supplier, 'address'),

			);
			echo CJSON::encode($object);
		}
	}
	
	public function actionAjaxJsonProduct()
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$productId = (isset($_POST['ProductSupplier']['product_id'])) ? $_POST['ProductSupplier']['product_id'] : '';

			$product = Product::model()->findByPk($productId);

			$object = array(
				'product_id' => CHtml::value($product, 'id'),
				'product_name' => CHtml::value($product, 'name'),
				'product_description' => CHtml::value($product, 'description'),

			);
			echo CJSON::encode($object);
		}
	}
}
