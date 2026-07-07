<?php
$this->breadcrumbs = array(
	'Product Wastes'=>array('admin'),
	$model->name=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'Create ProductWaste', 'url'=>array('create')),
	array('label'=>'View ProductWaste', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage ProductWaste', 'url'=>array('admin')),
);
?>

<h1>Update ProductWaste <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>