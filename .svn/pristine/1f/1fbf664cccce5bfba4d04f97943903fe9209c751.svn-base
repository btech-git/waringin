
<?php
$this->breadcrumbs = array(
    'Sale Return' => array('create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>
<div id="detail_div">
    <?php
    $this->widget('zii.widgets.CDetailView', array(
        'data' => $saleReturn,
        'attributes' => array(
            array(
                'label' => 'Sale Retur #',
                'value' => $saleReturn->getCodeNumber(SaleReturnHeader::CN_CONSTANT),
            ),
            array(
                'label' => 'Tanggal',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $saleReturn->date),
            ),
            array(
                'label' => 'SO #',
                'type' => 'raw',
                'value' => CHtml::link(CHtml::encode($saleReturn->saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT)), array('/transaction/sale/view', 'id' => $saleReturn->sale_header_id), array('target' => 'blank')),
            ),
            array(
                'label' => 'Tanggal SO',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($saleReturn, 'saleHeader.date'))),
            ),
            array(
                'label' => 'Customer',
                'value' => $customer->company,
            ),
            array(
                'label' => 'Catatan',
                'value' => CHtml::encode(CHtml::value($saleReturn, 'note')),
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
            'saleDetail.item.unit.name: Satuan',
            array(
                'header' => 'Quantity',
                'value' => 'number_format($data->quantity, 2)',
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
        <tr style="background-color: #60C4FF">
            <td style="font-weight: bold;">Total:</td>
            <td style="font-weight: bold; text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleReturn, 'subTotal'))); ?></td>
            <td></td>
        </tr>
    </table>

    <br />
    <div id="link">
        <?php echo CHtml::link('Create', array('create')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>

    </div>
</div>

