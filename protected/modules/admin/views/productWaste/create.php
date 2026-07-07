<?php
$this->breadcrumbs = array(
	'Product Wastes'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage ProductWaste', 'url'=>array('admin')),
);
?>

<h1>Create ProductWaste</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>