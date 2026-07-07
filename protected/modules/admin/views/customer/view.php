<?php
$this->breadcrumbs = array(
	'Customers'=>array('index'),
	$model->name,
);

$this->menu = array(
	array('label'=>'List Customer', 'url'=>array('index')),
	array('label'=>'Create Customer', 'url'=>array('create')),
	array('label'=>'Update Customer', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Customer', 'url'=>array('admin')),
);
?>

<h1>View Customer #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'code',
		'name',
		'company',
		'address',
		'city',
		'province',
		'phone',
		'fax',
		'email',
		'bank_name',
		'branch',
		'note',
		'invoice_due_days',
		'available_credit',
		'credit_limit',
		'discount_default',
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
