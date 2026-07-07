<?php
	$this->breadcrumbs = array(
		'Sale Invoice'=>array('admin'),
		'Update',
	);
?>

<h1>Revisi Faktur Penjualan</h1>

<?php echo $this->renderPartial('_form', array(
	'saleInvoice' => $saleInvoice,
	'deliveryHeader' => $deliveryHeader,
	'deliveryHeaderDataProvider' => $deliveryHeaderDataProvider,
	'saleReturnHeader' => $saleReturnHeader,
	'saleReturnHeaderDataProvider' => $saleReturnHeaderDataProvider,
	'customerId' => $customerId,
)); ?>