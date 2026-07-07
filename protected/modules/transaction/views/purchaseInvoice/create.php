<?php
	$this->breadcrumbs = array(
		'Purchase Invoice'=>array('admin'),
		'Create',
	);
?>

<h1>Rincian Laporan Pembelian Bahan</h1>

<?php echo $this->renderPartial('_form', array(
	'purchaseInvoice' => $purchaseInvoice,
	'classifyHeader' => $classifyHeader,
	'classifyHeaderDataProvider' => $classifyHeaderDataProvider
));?>
