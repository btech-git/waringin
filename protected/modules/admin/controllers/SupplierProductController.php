<?php

class SupplierProductController extends CrudController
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
		$supplier = $this->instantiate(null);
		$supplier->header->date_created = date("Y-m-d");
		$supplier->header->supplier_type = 1;
		$supplier->addProductCategories();
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($supplier);
	
			if ($supplier->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $supplier->header->id));
		}
		
		$this->render('create', array(
			'supplier'=>$supplier,
		));
	}

	public function actionUpdate($id)
	{
		$supplier = $this->instantiate($id);
		
		if (isset($_POST['Submit']))
		{
			$this->loadState($supplier);
			
			if ($supplier->save(Yii::app()->db))
				$this->redirect(array('view', 'id' => $supplier->header->id));
		}

		$this->render('update', array(
			'supplier'=>$supplier,
		));
	}

	public function actionAdmin()
	{
		$model = new Supplier('search');
		$model->unsetAttributes();
			
		if (isset($_GET['Supplier']))
			$model->attributes = $_GET['Supplier'];
		
		$dataProvider = $model->searchForAdminMaterial();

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
	
	public function instantiate($id)
	{
		if (empty($id))
			$supplierProduct = new SupplierProductComponent(new Supplier, array());
		else
		{
			$supplier = $this->loadModel($id);
			$supplierProduct = new SupplierProductComponent($supplier, $supplier->productSuppliers);
		}
		
		return $supplierProduct;
	}
	
	protected function loadState(&$supplier)
	{
		if (isset($_POST['Supplier']))
			$supplier->header->attributes = $_POST['Supplier'];
		
		if (isset($_POST['ProductSupplier']))
		{
			foreach ($_POST['ProductSupplier'] as $i => $item)
			{
				if (isset($supplier->details[$i]))
					$supplier->details[$i]->attributes = $item;
				else
				{
					$detail = new ProductSupplier();
					$detail->attributes = $item;
					$supplier->details[] = $detail;
				}
			}
			if (count($_POST['ProductSupplier']) < count($supplier->details))
				array_splice($supplier->details, $i + 1);
		}
		else
			$supplier->details = array();
	}
}
