
<?php
$this->breadcrumbs = array(
    'Purchase Invoice Item' => array('create'),
    'View',
);
?>
<h1>Rincian Laporan Pembelian Barang</h1>
<div id="detail_div">
    <?php
    $this->widget('zii.widgets.CDetailView', array(
        'data' => $purchaseInvoiceItem,
        'attributes' => array(
            array(
                'label' => 'Purchase Invoice Item #',
                'value' => $purchaseInvoiceItem->getCodeNumber(PurchaseInvoiceItem::CN_CONSTANT),
            ),
            array(
                'label' => 'Tanggal',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $purchaseInvoiceItem->date),
            ),
            array(
                'label' => 'Due Date',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $purchaseInvoiceItem->due_date),
            ),
            array(
                'label' => 'Receive #',
                'value' => $purchaseInvoiceItem->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM),
            ),
            array(
                'label' => 'Tanggal Penerimaan',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $purchaseInvoiceItem->receiveHeader->date),
            ),
            array(
                'label' => 'Catatan',
                'value' => $purchaseInvoiceItem->note,
            ),
        ),
    ));
    ?>

    <?php
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'delivery-detail-grid',
        'dataProvider' => $detailsDataProvider,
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

    <table>
        <tr style="background-color: skyblue">
            <td style="font-weight: bold; text-align: right; width:80%;">Total:</td>
            <td style="font-weight: bold; text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceItem, 'totalInvoice'))); ?>
            </td>
        </tr>
        <tr style="background-color: skyblue">
            <td style="font-weight: bold; text-align: right; width:80%;">DP 1</td>
            <td style="font-weight: bold; text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceItem, 'downpayment_1'))); ?>
            </td>
        </tr>
    </table>
    <br/>

    <div id="link">
        <?php echo CHtml::link('Create', array('create')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>
        <?php echo CHtml::link('Print', array('memo', 'id' => $purchaseInvoiceItem->id), array('target' => '_blank')); ?>
    </div>
</div>

