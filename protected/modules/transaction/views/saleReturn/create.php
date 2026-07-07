<?php
$this->breadcrumbs = array(
	'Sale Return'=>array('admin'),
	'Create',
);
?>

<h1>Retur Penjualan Barang</h1>

<?php echo $this->renderPartial('_form', array(
	'saleReturn'=>$saleReturn,
	'saleHeader'=>$saleHeader,
	'saleHeaderDataProvider'=>$saleHeaderDataProvider,
	'customerCompany' => $customerCompany,
));