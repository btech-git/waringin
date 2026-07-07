<?php
$this->breadcrumbs = array(
	'Product Suppliers'=>array('index'),
	$model->id,
);

$this->menu = array(
	array('label'=>'List ProductSupplier', 'url'=>array('index')),
	array('label'=>'Create ProductSupplier', 'url'=>array('create')),
	array('label'=>'Update ProductSupplier', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete ProductSupplier', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage ProductSupplier', 'url'=>array('admin')),
);
?>

<h1>View ProductSupplier #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'product.name',
		'supplier.name',
		'unit_price',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
