<?php
$this->breadcrumbs = array(
	'Suppliers'=>array('admin'),
	$supplier->header->name=>array('view', 'id'=>$supplier->header->id),
	'Update',
);

$this->menu = array(
	array('label'=>'Create Supplier', 'url'=>array('create')),
	array('label'=>'View Supplier', 'url'=>array('view', 'id'=>$supplier->header->id)),
	array('label'=>'Manage Supplier', 'url'=>array('admin')),
);
?>

<h1>Update Supplier Bahan<?php echo $supplier->header->id; ?></h1>

<?php echo $this->renderPartial('_form', array(
	'supplier'=>$supplier,
)); ?>