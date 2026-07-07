<?php
$this->breadcrumbs = array(
	'Product Wastes'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create ProductWaste', 'url'=>array('create')),
	array('label'=>'Update ProductWaste', 'url'=>array('update', 'id'=>$model->id)),
//	array('label'=>'Delete ProductWaste', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage ProductWaste', 'url'=>array('admin')),
);
?>

<h1>View ProductWaste #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
        array(
            'label' => 'Satuan',
            'value' => $model->unit->name,
        ),
		'status',
	),
)); ?>
