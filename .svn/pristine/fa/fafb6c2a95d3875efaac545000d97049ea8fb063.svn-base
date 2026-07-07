<?php
//$purchase as a PurchaseHeader model

$this->breadcrumbs = array(
    'Purchase' => array('/transaction/purchase/create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Purchase Order View<?php //echo $this->id . '/' . $this->action->id;    ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $purchase,
    'attributes' => array(
        array(
            'label' => 'Order Pembelian #',
            'value' => $purchase->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($purchase, 'date'))),
        ),
        array(
            'label' => 'Supplier',
            'value' => $supplier->company,
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($purchase, 'note')),
        ),
        array(
            'label' => 'Pengiriman',
            'value' => $purchase->statusDelivery,
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'productCategory.name: Nama Bahan',
        array(
            'header' => 'Berat',
            'value' => 'number_format(CHtml::value($data, "weight"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align:right; width: 80%">
            Total Berat:
        </td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchase, 'totalWeight')))); ?>
        </td>
    </tr>

    <tr style="background-color: skyblue">
        <td style="text-align:right; width: 80%">
            DP 1:
        </td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchase, 'downpayment_1')))); ?>
        </td>
    </tr>
</table>

<br />


<br />
<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $purchase->id), array('target' => '_blank')); ?>
</div>