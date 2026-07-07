<?php
$this->breadcrumbs = array(
	's'=>array('admin'),
	$model->name=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'Create ', 'url'=>array('create')),
	array('label'=>'View ', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage ', 'url'=>array('admin')),
);
?>

<h1>Update Supplier Barang <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array(
	'model'=>$model,
//	'product' => $product,
//	'products' => $products,
//	'products' => $products
	)); ?>