<?php
	$this->breadcrumbs = array(
		'ProductionReceive'=>array('admin'),
		'Create',
	);
?>

<h1>Bukti Penerimaan Barang Jadi</h1>

<?php echo $this->renderPartial('_form', array(
	'productionReceive'=>$productionReceive,
	'productionRequestHeader'=>$productionRequestHeader,
	'dataProvider' => $dataProvider,
	'item' => $item,
	'itemDataProvider' => $itemDataProvider,
)); ?>