<?php
$this->breadcrumbs = array(
	'Receive'=>array('admin'),
	'Create',
);
?>

<h1>Penerimaan Barang</h1>

<?php echo $this->renderPartial('_form', array(
	'receiveItem'=>$receiveItem,
	'purchaseHeader'=>$purchaseHeader,
	'purchaseHeaderDataProvider'=>$purchaseHeaderDataProvider,
	'supplierCompany' => $supplierCompany,
));