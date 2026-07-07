
<?php
$this->breadcrumbs = array(
    'Receive' => array('create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>
<div id="detail_div">
    <?php
    $this->widget('zii.widgets.CDetailView', array(
        'data' => $receiveItem,
        'attributes' => array(
            array(
                'label' => 'Penerimaan #',
                'value' => $receiveItem->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM),
            ),
            array(
                'label' => 'Tanggal',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $receiveItem->date),
            ),
            array(
                'label' => 'PO #',
                'type' => 'raw',
                'value' => CHtml::link(CHtml::encode($receiveItem->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_ITEM)), array('/transaction/purchase/view', 'id' => $receiveItem->purchase_header_id), array('target' => 'blank')),
            ),
            array(
                'label' => 'Tanggal PO',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($receiveItem, 'purchaseHeader.date'))),
            ),
            array(
                'label' => 'Supplier',
                'value' => $supplier->company,
            ),
            array(
                'label' => 'Catatan',
                'value' => CHtml::encode(CHtml::value($receiveItem, 'note')),
            ),
            array(
                'label' => 'Supplier SJ',
                'value' => CHtml::encode(CHtml::value($receiveItem, 'manual_number')),
            ),
        ),
    ));
    ?>

    <?php
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'material-receive-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            'purchaseDetailItem.product_name: Nama Barang',
//			array(
//				'header' => 'Belum Terima',
//				'value' => 'number_format(CHtml::encode(CHtml::value($data, "purchaseQuantityRemaining")))',
//				'htmlOptions'=>array(
//					'style'=>'text-align: right',
//				),
//			),
            array(
                'header' => 'Quantity Terima',
                'value' => 'number_format($data->quantity, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            'purchaseDetailItem.unit.name: Satuan'
        ),
    ));
    ?>
    <br />

    <table>
        <tr style="background-color: #60C4FF">
            <td style="font-weight: bold;">Total:</td>
            <td style="font-weight: bold; text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($receiveItem, 'totalItem'))); ?></td>
            <td></td>
        </tr>
    </table>

    <br />
    <div id="link">
        <?php echo CHtml::link('Create', array('create')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>
    </div>
</div>

