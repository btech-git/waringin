<?php
//$press as a PressHeader model

$this->breadcrumbs = array(
    'Press' => array('/transaction/press/create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Press Order View<?php //echo $this->id . '/' . $this->action->id;    ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $press,
    'attributes' => array(
        array(
            'label' => 'Press #',
            'value' => $press->getCodeNumber(PressHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($press, 'date'))),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($press, 'note')),
        )
    ),
));
?>

<h2>Product</h2>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'press-detail-grid',
    'dataProvider' => $detailProductsDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'classifyDetail.product.name: Jenis Bale',
        array(
            'header' => 'Jumlah',
            'value' => 'number_format(CHtml::value($data, "quantity"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Berat',
            'value' => 'number_format(CHtml::value($data, "weight"), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'classifyDetail.product.unit.name: Satuan',
        'memo'
    ),
));
?>
<table>
    <tr style="background-color: skyblue">
        <td style="text-align:right;">
            Total:
        </td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($press, 'totalQuantity')))); ?>
        </td>

        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($press, 'totalWeight')))); ?>
        </td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
</table>
<br />



<br />
<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $press->id), array('target' => '_blank')); ?>
</div>