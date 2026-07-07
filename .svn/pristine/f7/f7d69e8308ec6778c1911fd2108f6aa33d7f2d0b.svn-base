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

<h1>Rincian Laporan Pembelian Bahan View<?php //echo $this->id . '/' . $this->action->id;                ?></h1>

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
            'label' => 'Delivery',
            'value' => $model->getFlagLiteral(CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.is_delivered'))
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
        array(
            'label' => 'Lebih Bayar?',
            'value' => CHtml::encode(CHtml::value($model, 'isExtraPaid')),
        ),
        array(
            'label' => 'Payment Status',
            'value' => CHtml::encode(CHtml::value($model, 'paidStatus')),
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
        'productWaste.name: SAMPAH',
        array(
            'header' => 'Berat (KG)',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>
<br />

<table style="background-color: aquamarine">
    <?php $productCategoryId = 0; ?>
    <?php foreach ($model->purchaseInvoiceDetails as $detail): ?>
        <?php if ($productCategoryId != CHtml::value($detail, 'classifyDetail.product.product_category_id')): //to prevent making <tr> of same category ?>
            <tr>
                <td style="text-align: right; font-weight: bold;">
                    Berat <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?>
                </td>

                <td style="text-align: right; font-weight: bold;">
                    <?php echo ($model->classifyHeader != NULL) ? 
						CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->classifyHeader->getTotalPurchaseDetailWeight(
						CHtml::value($detail, 'classifyDetail.product.product_category_id')))) : 'No Classify Header';
                    ?>
                </td>

                <td style="text-align:right; width: 10%;">
                    <?php echo ($model->classifyHeader != NULL) ?
                        CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->classifyHeader->getPurchaseDetailSackWeight(
                        CHtml::value($detail, 'classifyDetail.product.product_category_id')))) : 0.00;
                    ?>
                </td>

                <td style="text-align:right; width: 10%;">
                    <?php echo ($model->classifyHeader != NULL) ?
                        CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->classifyHeader->getTotalProductPlusSackWeight(
                        CHtml::value($detail, 'classifyDetail.product.product_category_id')))) : 0.00;
                    ?>
                </td>

                <td style="text-align: right; font-weight: bold">
                    <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?>
                </td>
                <td style="text-align: right;">Rp</td>
                <td style="text-align: right;font-weight: bold;  width: 20%;">
                    <span id="total_weight_detail_<?php echo CHtml::value($detail, 'classifyDetail.product.product_category_id'); ?>">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->getSubTotalPurchaseDetailByUpdate(CHtml::value($detail, 'classifyDetail.product.product_category_id')))); ?>
                    </span>
                </td>
            </tr>
        <?php endif; ?>

        <?php $productCategoryId = CHtml::value($detail, 'classifyDetail.product.product_category_id'); ?>
    <?php endforeach; ?>

    <tr>
        <td style="font-weight: bold; text-align:right;">Berat Waste</td>
        <td style="font-weight: bold; text-align:right; width: 10%;">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalWaste'))); ?>
        </td>
        <td style="text-align:right; width: 10%;">0
            <?php /*echo ($model->classifyHeader != NULL) ?
                CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalWaste'))) : 0.00;
            */ ?>
        </td>
        <td style="text-align:right; width: 10%;">
            <?php echo ($model->classifyHeader != NULL) ?
                CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalWaste'))) : 0.00;
            ?>
        </td>
        <td style="font-weight: bold; text-align:right">Total</td>
        <td style="text-align: right;">Rp</td>
        <td style="border-top: 1px solid; text-align:right; width: 30%;">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalClassifyByUpdate'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;">Total Berat</td>
        <td style="border-top: 1px solid; font-weight: bold; text-align:right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalWeight'))); ?>
        </td>
        <td></td>
        <td style="border-top: 1px solid; font-weight: bold; text-align:right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'classifyHeader.grandTotalWeightWithSack'))); ?>
        </td>
        <td style="font-weight: bold; text-align:right;">Biaya Lain-lain</td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align:right;">
			+ <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'miscellaneous_fee'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;" colspan="5">Nilai Total</td>
        <td style="text-align: right; width: 2%;">Rp</td>
        <td style="border-top: 1px solid; text-align:right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'subTotalByUpdate'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;" colspan="5">DP 1</td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align:right;">
			- <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;" colspan="5">DP 2</td>
        <td style="text-align: right;">Rp</td>
        <td style="text-align:right;">
			- <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'downpayment_2'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;" colspan="5">Grand Total</td>
        <td style="text-align: right;">Rp</td>
        <td style="border-top: 1px solid; font-weight: bold; text-align: right">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'grandTotalByUpdate'))); ?>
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
