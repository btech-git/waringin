<?php
//$model as a PurchaseHeader model

$this->breadcrumbs = array(
    'Purchase Invoice' => array('create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Purchase Invoice View<?php //echo $this->id . '/' . $this->action->id;   ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $model,
    'attributes' => array(
        array(
            'label' => 'Invoice Pembelian #',
            'value' => $model->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'date'))),
        ),
        array(
            'label' => 'Supplier',
            'value' => $model->classifyHeader->receiveHeader->purchaseHeader->supplier->company,
        ),
        array(
            'label' => 'Alamat',
            'value' => $model->classifyHeader->receiveHeader->purchaseHeader->supplier->address,
        ),
        array(
            'label' => 'Jatuh Tempo',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'due_date'))),
        ),
        array(
            'label' => 'P O #',
            'value' => $model->classifyHeader->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT),
        ),
        array(
            'label' => 'Tanggal P O',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.date'))),
        ),
        array(
            'label' => 'Penerimaan #',
            'value' => $model->classifyHeader->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'classifyHeader.receiveHeader.date'))),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($model, 'note')),
        ),
    ),
));
?>
<br />

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'saleInvoice-grid',
    'dataProvider' => $purchaseInvoiceDetailDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'classifyDetail.product.name: Nama Barang',
        'classifyDetail.product.productCategory.name: Kategori',
        array(
            'header' => 'Weight',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "classifyDetail.weight")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Harga Satuan',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "unit_price")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "total")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'saleInvoice-grid',
    'dataProvider' => $classifyWasteDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        'productCategory.name: Nama Barang',
        array(
            'header' => 'Weight Label',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight_label")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Weight Water',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight_water")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Weight PVC',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight_pvc")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Weight Bottle',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight_bottle")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Weight Sack',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight_sack")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Weight Others',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight_others")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total (kg)',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "totalWeight")), 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>
<br />

<table style="background-color: aquamarine">
    <tr>
        <td style="font-weight: bold; text-align:right; width: 90%;">Total Sortir</td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align:right; width: 10%;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalClassifyByUpdate'))); ?>
        </td>
    </tr>



    <tr>
        <td style="font-weight: bold; text-align:right;">Ongkos Kirim</td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align:right;">+ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.delivery_cost'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;">Lain-lain</td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align:right;">+ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'miscellaneous_fee'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;">DP 1</td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align:right;">- <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;">DP 2</td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align:right;">- <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'downpayment_2'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;">Grand Total</td>
        <td style="text-align: right;">Rp</td>
        <td style="font-weight: bold; text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'grandTotalByUpdate'))); ?>
        </td>
    </tr>
</table>

<br />
<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $model->id), array('target' => '_blank')); ?>
</div>
<br />
<?php echo CHtml::beginForm(); ?>
<div>

    <?php if ((int) $model->is_paid === PurchaseInvoiceHeader::PENDING): ?>
        <?php echo CHtml::submitButton('Pay', array('name' => 'Submit')); ?>
    <?php endif; ?>
</div>
<?php echo CHtml::endForm(); ?>
