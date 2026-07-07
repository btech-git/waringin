<?php
$this->breadcrumbs = array(
    'Sale Receipt' => array('create'),
    'View',
);
?>
<h1>View Tanda Terima Penjualan</h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleReceipt,
    'attributes' => array(
        array(
            'label' => 'Tanda Terima #',
            'value' => $saleReceipt->getCodeNumber(SaleReceiptHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleReceipt, 'date'))),
        ),
        array(
            'label' => 'Jatuh Tempo',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleReceipt, 'due_date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => CHtml::encode(CHtml::value($customer, 'company')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($saleReceipt, 'note')),
        ),
//		array(
//			'label' => 'Status',
//			'value' => ($saleReceipt->is_inactive == 0) ? 'Active' : 'Inactive'
//		)
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'sale-receipt-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        array(
            'header' => 'Invoice #',
            'type' => 'raw',
            'value' => 'CHtml::link($data->saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT),
				array("/accounting/saleInvoice/view", "id" => $data->saleInvoice->id))',
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($data, "saleInvoice.date")))'
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "saleInvoice.totalSale")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Memo',
            'value' => 'CHtml::encode(CHtml::value($data, "memo"))',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width: 80%">Total</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleReceipt, 'totalDetail'))); ?></td>
    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $saleReceipt->id), array('target' => '_blank')); ?>
</div>