<?php
$this->breadcrumbs = array(
    'Production Request' => array('/transaction/productionRequest/create'),
    'View',
);
?>
<h1>Bon Permintaan Bahan Baku</h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $productionRequest,
    'attributes' => array(
        array(
            'label' => 'Bon Permintaan Bahan Baku #',
            'value' => $productionRequest->getCodeNumber(ProductionRequestHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal Produksi',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $productionRequest->date_production),
        ),
        array(
            'label' => 'Tanggal Permintaan',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $productionRequest->date_request),
        ),
        array(
            'label' => 'Catatan',
            'value' => $productionRequest->note,
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'product.name: Nama Barang',
        'product.productCategoryIdTop.name: Kategori',
        array(
            'header' => 'Jumlah',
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
        'product.unit.name: Ukuran',
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align:right; width: 55%">
            Total
        </td>
        <td style="text-align: right; width: 15%">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($productionRequest, 'totalQuantity')))); ?>
        </td>
        <td style="text-align: right;width: 10%">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($productionRequest, 'totalWeight')))); ?>
        </td>
        <td style="text-align: left;width: 20%">&nbsp;</td>
    </tr>


</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $productionRequest->id)); ?>
</div>