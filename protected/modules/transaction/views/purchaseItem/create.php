<?php
	$this->breadcrumbs = array(
		'Purchase Order'=>array('admin'),
		'Create',
	);
?>

<h1>Pembelian Barang</h1>

<?php echo $this->renderPartial('_form', array(
	'purchaseItem' => $purchaseItem,
	'supplier' => $supplier,
	'item' => $item,
	'itemDataProvider' => $itemDataProvider
));?>
