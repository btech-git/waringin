<?php
$this->breadcrumbs = array(
    'Products' => array('admin'),
    $model->name,
);

$this->menu = array(
    array('label' => 'Create Product', 'url' => array('create')),
    array('label' => 'Update Product', 'url' => array('update', 'id' => $model->id)),
//	array('label'=>'Delete Product', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
    array('label' => 'Manage Product', 'url' => array('admin')),
);
?>

<h1>View Product #<?php echo $model->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $model,
    'attributes' => array(
        'id',
        array(
            'label' => 'Category',
            'value' => $model->productCategory->name,
        ),
        'name',
        'description',
        array(
            'label' => 'Satuan',
            'value' => $model->unit->name,
        ),
        array(
            'label' => 'Ongkos Kirim',
            'value' => $model->shippingFeeStatus,
        ),
        'status',
    ),
));
?>
