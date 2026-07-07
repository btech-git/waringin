<?php
//$purchaseItem as a PurchaseHeader model

$this->breadcrumbs = array(
    'Sale' => array('/transaction/sale/create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Sale Order View<?php //echo $this->id . '/' . $this->action->id;     ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $sale,
    'attributes' => array(
        array(
            'label' => 'Penjualan #',
            'value' => $sale->getCodeNumber(SaleHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($sale, 'date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => $customer->company,
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($sale, 'note')),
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
        'item.name: Nama Barang',
        array(
            'header' => 'Unit',
            'value' => 'CHtml::encode(CHtml::value($data, "item.unit.name"))'
        ),
        array(
            'header' => 'Quantiy',
            'value' => 'number_format(CHtml::value($data, "quantity"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Weight',
            'value' => 'number_format(CHtml::value($data, "weight"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Weight Total',
            'value' => 'number_format(CHtml::value($data, "totalWeight"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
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
        <td style="text-align: right; width: 74%;">
            Sub Total:
        </td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'subTotal')))); ?>
        </td>		
    </tr>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 74%;">
            Discount: <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'discount')))); ?>%
        </td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align: right">
            -<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'discountAmount')))); ?>
        </td>		
    </tr>
<!--	<tr style="background-color: skyblue">
                <td style="text-align: right; width: 74%;">
                        Shipping Fee:
        </td>
                <td style="text-align: right;">Rp</td>
                <td style="text-align: right">
                        +<?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
            //CHtml::encode(CHtml::value($sale, 'shipping_fee')))); ?>
        </td>		
    </tr>-->
    <?php if ($sale->is_tax): ?>
        <tr style="background-color: skyblue">
            <td style="text-align:right; width: 74%">
                PPN <?php echo CHtml::encode(CHtml::value($sale, 'taxPercentage')); ?>%
            </td>
            <td style="text-align: right;">Rp</td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'calculatedTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 74%;">
            Grand Total:
        </td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($sale, 'grandTotal')))); ?>
        </td>		
    </tr>

</table>

<br />
<br />

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $sale->id), array('target' => '_blank')); ?>
</div>