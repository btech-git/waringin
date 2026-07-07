<?php
$this->breadcrumbs = array(
	'Suppliers'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage Supplier', 'url'=>array('admin')),
);
?>

<h1>Create Supplier <?php echo ($model->supplier_type == 1) ? 'Bahan' : 'Barang' ;?></h1>

<?php echo $this->renderPartial('_form', array(
	'model'=>$model,
//	'product' => $product,
//	'productCategories' => $productCategories,
//	'productSuppliers' => $productSuppliers,
//	'type' => $type
)); ?>