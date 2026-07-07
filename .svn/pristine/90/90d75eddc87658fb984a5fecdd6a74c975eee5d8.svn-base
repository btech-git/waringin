
<?php
$this->breadcrumbs = array(
    'Pengiriman Bahan Produksi' => array('create'),
    'View',
);
?>
<h1>Bukti Pengiriman Bahan Produksi</h1>
<div id="detail_div">
    <?php
    $this->widget('zii.widgets.CDetailView', array(
        'data' => $productionMaterial,
        'attributes' => array(
            array(
                'label' => 'Bukti Pengiriman Bahan Produksi #',
                'value' => $productionMaterial->getCodeNumber(ProductionMaterialHeader::CN_CONSTANT),
            ),
            array(
                'label' => 'Tanggal Pengiriman',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $productionMaterial->date),
            ),
            array(
                'label' => 'Bon Permintaan Bahan Produksi #',
                'type' => 'raw',
                'value' => CHtml::link(CHtml::encode($productionMaterial->productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)), array('/transaction/productionRequest/view', 'id' => $productionMaterial->production_request_header_id), array('target' => 'blank')),
            ),
            array(
                'label' => 'Tanggal Bon',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($productionMaterial, 'productionRequestHeader.date_production'))),
            ),
            array(
                'label' => 'Catatan',
                'value' => CHtml::encode(CHtml::value($productionMaterial, 'note')),
            ),
        ),
    ));
    ?>

    <?php
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'material-receive-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            'productionRequestDetail.product.name: Nama Barang',
            array(
                'header' => 'Quantity Permintaan',
                'value' => 'number_format($data->productionRequestDetail->quantity, 2)',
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
            'productionRequestDetail.product.unit.name: Satuan'
        ),
    ));
    ?>
    <br />

    <table>
        <tr style="background-color: #60C4FF">
            <td style="font-weight: bold;">Total:</td>
            <td style="font-weight: bold; text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($productionMaterial, 'total'))); ?></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <br />

    <div id="link">
        <?php echo CHtml::link('Create', array('create')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>
        <?php echo CHtml::link('Print', array('memo', 'id' => $productionMaterial->id), array('target' => '_blank')); ?>
    </div>


</div>

