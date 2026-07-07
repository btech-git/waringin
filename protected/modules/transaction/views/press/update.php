<?php
$this->breadcrumbs = array(
    'Press' => array('admin'),
    'Update',
);
?>

<h1>Barang Press</h1>

<?php
echo $this->renderPartial('_form', array(
    'press' => $press,
    'classifyHeader' => $classifyHeader,
    'classifyHeaderDataProvider' => $classifyHeaderDataProvider,
    'supplierCompany' => $supplierCompany,
    'purchaseHeader' => $purchaseHeader
));
?>
