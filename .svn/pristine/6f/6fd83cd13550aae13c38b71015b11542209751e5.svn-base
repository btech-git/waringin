
<?php
$this->breadcrumbs = array(
    'Delivery' => array('create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>
<div id="detail_div">
    <?php
    $this->widget('zii.widgets.CDetailView', array(
        'data' => $delivery,
        'attributes' => array(
            array(
                'label' => 'Pengiriman #',
                'value' => $delivery->getCodeNumber(DeliveryHeader::CN_CONSTANT),
            ),
            array(
                'label' => 'Tanggal Pengiriman',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $delivery->date),
            ),
            array(
                'label' => 'SO #',
                'type' => 'raw',
                'value' => CHtml::link(CHtml::encode($delivery->saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT)), array('/transaction/sale/view', 'id' => $delivery->sale_header_id), array('target' => 'blank')),
            ),
            array(
                'label' => 'Tanggal SO',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($delivery, 'saleHeader.date'))),
            ),
            array(
                'label' => 'Customer',
                'value' => $customer->company,
            ),
            array(
                'label' => 'Catatan',
                'value' => CHtml::encode(CHtml::value($delivery, 'note')),
            ),
        ),
    ));
    ?>

    <?php
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'material-receive-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            'saleDetail.item.name: Nama Barang',
            array(
                'header' => 'Quantity Order',
                'value' => 'number_format($data->saleDetail->quantity, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Quantity Kirim',
                'value' => 'number_format($data->quantity, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Berat',
                'value' => 'number_format($data->weight, 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            'saleDetail.item.unit.name: Satuan'
        ),
    ));
    ?>
    <br />

    <table>
        <tr style="background-color: #60C4FF">
            <td style="font-weight: bold;">Total:</td>
            <td style="font-weight: bold; text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($delivery, 'total'))); ?></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <br />
    <?php if (Yii::app()->user->hasFlash('error')): ?>
        <div class="flash-error">
            <?php echo Yii::app()->user->getFlash('error'); ?>
        </div>
    <?php endif; ?>	
    <div id="link">
        <?php echo CHtml::link('Create', array('create')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>
        <?php echo CHtml::link('Print', array('memo', 'id' => $delivery->id), array('target' => '_blank')); ?>
        <?php echo CHtml::link('Print Invoice', array('memoInvoice', 'id' => $delivery->id), array('target' => '_blank')); ?>
    </div>
    <!--        <div id="div-right" style="float:left; margin-left: 3px;">
    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::submitButton('Print Invoice', array('name' => 'PrintInvoice', 'class' => 'button-blue')); ?>
    <?php echo CHtml::endForm(); ?>
            </div>
            <div class="clear">&nbsp;</div>-->
</div>

