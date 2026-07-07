<?php
	$this->breadcrumbs = array(
		'Sale Invoice'=>array('admin'),
		'Create',
	);
?>

<h1>Faktur Penjualan</h1>

<?php echo $this->renderPartial('_form', array(
	'saleInvoice' => $saleInvoice,
	'deliveryHeader' => $deliveryHeader,
	'deliveryHeaderDataProvider' => $deliveryHeaderDataProvider,
	'customerCompany' => $customerCompany,
	'saleReturnHeader' => $saleReturnHeader,
	'saleReturnHeaderDataProvider' => $saleReturnHeaderDataProvider,
	'customerId' => $customerId,
	
)); ?>