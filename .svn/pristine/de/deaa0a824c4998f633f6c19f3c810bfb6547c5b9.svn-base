<?php
//$model as a PurchaseHeader model

$this->breadcrumbs = array(
    'Purchase Invoice' => array('create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Purchase Invoice View<?php //echo $this->id . '/' . $this->action->id;   ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $model,
    'attributes' => array(
        array(
            'label' => 'Invoice #',
            'value' => $model->getCodeNumber(PurchaseInvoiceItem::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'date'))),
        ),
        array(
            'label' => 'Jatuh Tempo',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'due_date'))),
        ),
        array(
            'label' => 'Supplier',
            'value' => $model->receiveHeader->purchaseHeader->supplier->company,
        ),
        array(
            'label' => 'Alamat',
            'value' => $model->receiveHeader->purchaseHeader->supplier->address,
        ),
        array(
            'label' => 'P O #',
            'value' => $model->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_ITEM),
        ),
        array(
            'label' => 'Tanggal P O',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'receiveHeader.purchaseHeader.date'))),
        ),
        array(
            'label' => 'Penerimaan #',
            'value' => $model->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'receiveHeader.date'))),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($model, 'note')),
        ),
    ),
));
?>
<br />

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'saleInvoice-grid',
    'dataProvider' => $receiveDetailDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'purchaseDetailItem.product_name: Nama Barang',
        'purchaseDetailItem.unit.name: Satuan',
        array(
            'header' => 'Quantity',
            'value' => 'number_format($data->quantity, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Unit Price',
            'value' => 'number_format($data->purchaseDetailItem->unit_price, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format($data->total, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        )
    ),
));
?>


<br />

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width:80%;">Total:</td>
        <td style="font-weight: bold; text-align: right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalInvoice'))); ?>
        </td>
    </tr>
</table>

<br />

<?php echo CHtml::beginForm(); ?>
<div>

    <?php if ((int) $model->is_paid === PurchaseInvoiceHeader::PENDING): ?>
        <?php echo CHtml::submitButton('Pay', array('name' => 'Submit')); ?>
    <?php endif; ?>
</div>
<?php echo CHtml::endForm(); ?>
