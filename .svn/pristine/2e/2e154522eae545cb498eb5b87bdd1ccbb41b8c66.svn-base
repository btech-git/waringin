<?php
//$purchaseItem as a PurchaseHeader model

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

<h1>Purchase Order Item View<?php //echo $this->id . '/' . $this->action->id;      ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $purchaseItem,
    'attributes' => array(
        array(
            'label' => 'Order Pembelian #',
            'value' => $purchaseItem->getCodeNumber(PurchaseHeader::CN_CONSTANT_ITEM),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($purchaseItem, 'date'))),
        ),
        array(
            'label' => 'Supplier',
            'value' => $supplier->company,
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($purchaseItem, 'note')),
        ),
        array(
            'label' => 'Pengiriman',
            'value' => $purchaseItem->statusDelivery,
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
        'product_name: Nama Barang',
        array(
            'header' => 'Quantiy',
            'value' => 'number_format(CHtml::value($data, "quantity"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Unit',
            'value' => 'CHtml::encode(CHtml::value($data, "unit.name"))'
        ),
        array(
            'header' => 'Unit Price',
            'value' => 'number_format(CHtml::value($data, "unit_price"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format(CHtml::value($data, "total"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        )
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align:right; width: 33%;">
            Total Quantity:
        </td>
        <td style="text-align: right; width: 21%;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseItem, 'totalQuantity')))); ?>
        </td>
        <td style="text-align: right; width: 24%;">
            Total:
        </td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseItem, 'subTotalItem')))); ?>
        </td>		
    </tr>

    <tr style="background-color: skyblue">
        <td></td>
        <td></td>
        <td style="text-align:right;">
            DP 1:
        </td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($purchaseItem, 'downpayment_1')))); ?>
        </td>
    </tr>
</table>

<br />


<br />
<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $purchaseItem->id), array('target' => '_blank')); ?>
</div>