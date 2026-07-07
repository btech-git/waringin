<?php
$this->breadcrumbs = array(
	'Product Suppliers'=>array('index'),
	$model->id=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'List ProductSupplier', 'url'=>array('index')),
	array('label'=>'Create ProductSupplier', 'url'=>array('create')),
	array('label'=>'View ProductSupplier', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage ProductSupplier', 'url'=>array('admin')),
);
?>

<h1>Update ProductSupplier <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array(
	'model'=>$model,
	'supplier' => $supplier,
	'product' => $product
	)); ?>