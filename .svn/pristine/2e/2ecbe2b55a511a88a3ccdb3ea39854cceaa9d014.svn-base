<?php
$this->breadcrumbs = array(
    'Sale Payment' => array('create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $salePayment,
    'attributes' => array(
        array(
            'label' => 'Pembayaran #',
            'value' => $salePayment->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($salePayment, 'date'))),
        ),
        array(
            'label' => 'Tanda Terima #',
            'type' => 'raw',
            'value' => ($salePayment->saleReceiptHeader === null) ? 'N/A' : CHtml::link($salePayment->saleReceiptHeader->getCodeNumber(SaleReceiptHeader::CN_CONSTANT), array('/transaction/saleReceipt/view', 'id' => $salePayment->saleReceiptHeader->id), array('target' => '_blank')
                    ),
        ),
        array(
            'label' => 'Retur #',
            'type' => 'raw',
            'value' => ($salePayment->saleReturnHeader === null) ? 'N/A' : CHtml::link($salePayment->saleReturnHeader->getCodeNumber(SaleReturnHeader::CN_CONSTANT), array('/transaction/saleReturn/view', 'id' => $salePayment->saleReturnHeader->id), array('target' => '_blank')
                    ),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($salePayment, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'sale-payment-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'account.name: Nama Akun',
        'paymentType.name: Jenis Pembayaran',
        array(
            'header' => 'Jumlah Bayar',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "amount")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>
<table>
    <tr>
        <td style="text-align: right; font-weight: bold">Jumlah Penerimaan:</td>
        <td style="text-align: right;font-weight: bold; width: 20%">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment->saleReceiptHeader, 'grand_total'))); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: right; font-weight: bold">Jumlah Bayar:</td>
        <td style="text-align: right;font-weight: bold; width: 20%">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment, 'totalAmount'))); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: right; font-weight: bold">Sisa Pembayaran:</td>
        <td style="text-align: right;font-weight: bold; width: 20%">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment, 'remaining'))); ?>
        </td>
    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $salePayment->id), array('target' => '_blank')); ?>
</div>
