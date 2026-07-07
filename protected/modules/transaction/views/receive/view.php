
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
        'data' => $receive,
        'attributes' => array(
            array(
                'label' => 'Penerimaan #',
                'value' => $receive->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT),
            ),
            array(
                'label' => 'Tanggal',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $receive->date),
            ),
            array(
                'label' => 'PO #',
                'type' => 'raw',
                'value' => CHtml::link(CHtml::encode($receive->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)), array('/transaction/purchase/view', 'id' => $receive->purchase_header_id), array('target' => 'blank')),
            ),
            array(
                'label' => 'Tanggal PO',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($receive, 'purchaseHeader.date'))),
            ),
            array(
                'label' => 'Supplier',
                'value' => $supplier->company,
            ),
            array(
                'label' => 'Catatan',
                'value' => CHtml::encode(CHtml::value($receive, 'note')),
            ),
            array(
                'label' => 'Manual Number',
                'value' => CHtml::encode(CHtml::value($receive, 'manual_number')),
            ),
        ),
    ));
    ?>

    <?php
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'material-receive-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            'productCategory.name: Nama Bahan',
//			array(
//				'header' => 'Belum Terima',
//				'value' => 'number_format(CHtml::encode(CHtml::value($data, "purchaseQuantityRemaining")))',
//				'htmlOptions'=>array(
//					'style'=>'text-align: right',
//				),
//			),
            array(
                'header' => 'Berat Terima',
                'value' => 'number_format($data->weight, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            'productCategory.unit.name: Satuan'
        ),
    ));
    ?>
    <br />

    <table>
        <tr style="background-color: #60C4FF">
            <td style="font-weight: bold;">Total:</td>
            <td style="font-weight: bold; text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($receive, 'total'))); ?></td>
            <td></td>
        </tr>
    </table>

    <br />
    <div id="link">
        <?php echo CHtml::link('Create', array('create')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>

    </div>
</div>

