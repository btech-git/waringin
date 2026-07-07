
<?php
$this->breadcrumbs = array(
    'Sortir' => array('create'),
    'View',
);
?>
<h1>Sortir / <?php echo $this->action->id; ?></h1>
<div id="detail_div">
    <?php
    $this->widget('zii.widgets.CDetailView', array(
        'data' => $classify,
        'attributes' => array(
            array(
                'label' => 'Sortir #',
                'value' => $classify->getCodeNumber(ClassifyHeader::CN_CONSTANT),
            ),
            array(
                'label' => 'Tanggal',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $classify->date),
            ),
            array(
                'label' => 'Penerimaan #',
                'type' => 'raw',
                'value' => CHtml::link(CHtml::encode($classify->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT)), array('/transaction/receive/view', 'id' => $classify->receive_header_id), array('target' => 'blank')),
            ),
            array(
                'label' => 'Tanggal Penerimaan',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($classify, 'receiveHeader.date'))),
            ),
            array(
                'label' => 'Supplier',
                'value' => $supplier->company,
            ),
            array(
                'label' => 'Catatan',
                'value' => CHtml::encode(CHtml::value($classify, 'note')),
            ),
        ),
    ));
    ?>

    <?php
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'classify-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            'product.name: Nama Barang',
            'product.productCategory.name: Kategori',
            array(
                'header' => 'Berat',
                'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight")), 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: center',
                ),
            ),
			array(
                'header' => 'Berat Karung',
                'value' => 'number_format(CHtml::encode(CHtml::value($data, "additionalSackWeight")), 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: center',
                ),
            ),
            'product.productCategory.unit.name: Satuan'
        ),
    ));
    ?>

    <br />
    <?php
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'waste-detail-grid',
        'dataProvider' => $wastesDataProvider,
        'columns' => array(
            'productWaste.name: Sampah',
            array(
                'header' => 'Berat',
                'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight")), 2)',
                'htmlOptions' => array(
                    'style' => 'text-align: center',
                ),
            ),
            'product.unit.name: Satuan'
        ),
    ));
    ?>
    <br />
    <table>
<!--		<tr style="background-color: #60C4FF">
                    <td style="font-weight: bold; text-align: right;">Total</td>
                    <td style="font-weight: bold">: </td>
                    <td style="font-weight: bold; text-align: right">
                            <span id="grand_total">
        <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'grandTotal')));  ?>
                            </span>
                    </td>
                    <td></td>
            </tr>-->



        <?php $productCategoryId = 0; ?>
        <?php foreach ($classify->classifyDetails as $detail): ?>
            <?php if ($productCategoryId != CHtml::value($detail, 'product.product_category_id')): //to prevent making <tr> of same category ?>
                <tr style="background-color: azure">
                    <td style="text-align: right; font-weight: bold; width: 75%;">Total</td>
                    <td style="font-weight: bold; width: 10%;">
                        <?php echo CHtml::encode(CHtml::value($detail, 'product.productCategory.name')); ?>
                    </td>
                    <td style="font-weight: bold; width: 5%;">: </td>
                    <td style="text-align: right;font-weight: bold;  width: 10%;">
                        <span id="total_weight_detail_<?php echo CHtml::value($detail, 'product.product_category_id'); ?>">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
                                $classify->getTotalPurchaseDetailWeight(CHtml::value($detail, 'product.product_category_id'))
                            )); ?>
                        </span>
                    </td>
                </tr>
            <?php endif; ?>

            <?php $productCategoryId = CHtml::value($detail, 'product.product_category_id'); ?>
        <?php endforeach; ?>

        <tr style="background-color: azure">
            <td style="font-weight: bold; text-align: right">Total</td>
            <td style="font-weight: bold">Waste</td>
            <td style="font-weight: bold">: </td>
            <td style="font-weight: bold; text-align: right">
                <span id="total_waste">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'totalWeightDetailWaste'))); ?>
                </span>
            </td>
        </tr>

        <tr style="background-color: #60C4FF">
            <td style="font-weight: bold; text-align: right;">Total</td>
            <td style="font-weight: bold;"></td>
            <td style="font-weight: bold">: </td>
            <td style="font-weight: bold; text-align: right">
                <span id="grand_total">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'grandTotal'))); ?>
                </span>
            </td>
        </tr>

        <tr style="background-color: #60C4FF">
            <td style="font-weight: bold; text-align: right;">Berat Karung</td>
            <td style="font-weight: bold;"></td>
            <td style="font-weight: bold">: </td>
            <td style="font-weight: bold; text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'weight_sack'))); ?>

            </td>
        </tr>

        <tr style="background-color: #60C4FF">
            <td style="font-weight: bold; text-align: right;">Total Penerimaan</td>
            <td style="font-weight: bold;"></td>
            <td style="font-weight: bold">: </td>
            <td style="font-weight: bold; text-align: right">
                <span id="total_receive">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'totalReceive'))); ?>
                </span>
            </td>
        </tr>

    </table>

    <div id="link">
        <?php echo CHtml::link('Create', array('create')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>

    </div>
</div>

