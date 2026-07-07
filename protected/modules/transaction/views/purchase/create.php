<?php
	$this->breadcrumbs = array(
		'Purchase Order'=>array('admin'),
		'Create',
	);
?>

<h1>Pembelian Bahan</h1>

<?php echo $this->renderPartial('_form', array(
	'purchase'=>$purchase,
	'supplier'=>$supplier,
));?>
