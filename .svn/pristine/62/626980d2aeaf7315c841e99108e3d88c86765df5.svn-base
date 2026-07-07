<?php

class ItemController extends CrudController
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
            
                $model = $this->instantiate(null);
           
                $products = Product::model()->findAll(array('order'=>'product_category_id_top'));
		$billOfMaterials = BillOfMaterial::model()->findAllByAttributes(
			array(
				'item_id' => $model->item->id
			));
                
                if (isset($_POST['Item']))
		{
			
                        $this->loadState($model);
                        $model->addAllProducts($products);
			     if ($model->save(Yii::app()->db))
				$this->redirect(array('view', 'id'=>$model->item->id));
		}

		$this->render('create', array(
			'model'=>$model,
                        'products' => $products,
                        'billOfMaterials' => $billOfMaterials
		));
	}

	public function actionUpdate($id)
	{
		$model = $this->instantiate($id);
                 
                $products = Product::model()->findAll(array('order'=>'product_category_id_top'));
		$billOfMaterials = BillOfMaterial::model()->findAllByAttributes(
			array(
				'item_id' => $model->item->id
			));

		if (isset($_POST['Item']))
		{
			 $this->loadState($model);
                         $model->addAllProducts($products);
			
                            if ($model->save(Yii::app()->db))
				$this->redirect(array('view', 'id'=>$model->item->id));
		}

		$this->render('update', array(
			'model'=>$model,
                        'products' => $products,
                        'billOfMaterials' => $billOfMaterials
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
		$dataProvider = new CActiveDataProvider('Item');
		$this->render('index', array(
			'dataProvider'=>$dataProvider,
		));
	}

	public function actionAdmin()
	{
		$model = new Item('search');
		$model->unsetAttributes();
		if (isset($_GET['Item']))
			$model->attributes = $_GET['Item'];

		$this->render('admin', array(
			'model'=>$model,
		));
	}

	public function loadModel($id)
	{
		$model = Item::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
        
        public function instantiate($id)
	{
                if (empty($id))
			$model = new MaterialComponent(new Item(), array());
		else
		{
			$item = $this->loadModel($id);
			$materials = BillOfMaterial::model()->findAllByAttributes(
				array(
					'item_id' => $id,
				));
			$model = new MaterialComponent($item, $materials);
		}
		
		return $model;
              
	}
	
	protected function loadState(&$model)
	{
		if (isset($_POST['Item']))
		{
			$model->item->attributes = $_POST['Item'];
		}
		
		if (isset($_POST['BillOfMaterial']))
		{
			foreach ($_POST['BillOfMaterial'] as $i => $item)
			{
				if (isset($model->materials[$i]))
					$model->materials[$i]->attributes = $item;
				else
				{
					$detail = new BillOfMaterial();
					$detail->attributes = $item;
					$model->materials[] = $detail;
				}
			}
			if (count($_POST['BillOfMaterial']) < count($model->materials))
				array_splice($model->materials, $i + 1);
		}
		else
			$model->materials = array();
	}
        
        
}
