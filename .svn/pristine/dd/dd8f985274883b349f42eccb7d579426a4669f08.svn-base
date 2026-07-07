<?php
$this->breadcrumbs = array(
    'Sale Invoice' => array('create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleInvoice,
    'attributes' => array(
        array(
            'label' => 'Faktur Penjualan#',
            'value' => $saleInvoice->getCodeNumber(saleInvoice::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleInvoice, 'date'))),
        ),
        array(
            'label' => 'Pengiriman #',
            'type' => 'raw',
            'value' => CHtml::link($deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT), array(
                '/transaction/delivery/view', 'id' => $deliveryHeader->id), array('target' => '_blank')
            ),
        ),
        array(
            'label' => 'Tanggal Kirim',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($deliveryHeader, 'date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => $customer->company,
        ),
        array(
            'label' => 'Jatuh Tempo',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleInvoice, 'due_date'))),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($saleInvoice, 'note')),
        ),
    ),
));
?>


<br/>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'delivery-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'saleDetail.item.name: Nama Barang',
        array(
            'header' => 'Quantity',
            'value' => 'number_format($data->quantity, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Harga',
            'value' => 'number_format($data->saleDetail->unit_price, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format($data->total, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<br />

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width: 80%">Sub Total</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($deliveryHeader, 'subTotal'))); ?></td>
    </tr>

</table>

<br/>


<br />
<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $saleInvoice->id), array('target' => '_blank')); ?>
</div>