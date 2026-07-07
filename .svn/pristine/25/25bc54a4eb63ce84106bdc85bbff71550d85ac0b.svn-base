<?php
$this->breadcrumbs = array(
	'Items'=>array('admin'),
	$model->item->name=>array('view', 'id'=>$model->item->id),
	'Update',
);

$this->menu = array(
	array('label'=>'Create Item', 'url'=>array('create')),
	array('label'=>'View Item', 'url'=>array('view', 'id'=>$model->item->id)),
	array('label'=>'Manage Item', 'url'=>array('admin')),
);
?>

<h1>Update Item <?php echo $model->item->id; ?></h1>

<?php echo $this->renderPartial('_form', array(
    'model'=>$model,
    'products' => $products,
    'billOfMaterials' => $billOfMaterials
 )); ?>