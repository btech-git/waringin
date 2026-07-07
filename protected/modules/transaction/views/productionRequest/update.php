<?php
$this->breadcrumbs = array(
	'Purchase'=>array('admin'),
	'Update',
);
?>

<h1>Revisi Bon Permintaan Bahan Baku</h1>

<?php echo $this->renderPartial('_form', array(
	'productionRequest'=>$productionRequest,
	'product'=>$product,
	'dataProvider' => $dataProvider,
)); ?>