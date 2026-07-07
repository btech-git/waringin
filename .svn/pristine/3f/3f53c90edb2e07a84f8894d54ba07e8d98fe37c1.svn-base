<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Bahan</th>
        <th style="text-align: center; width: 15%">Berat</th>
        <th style="text-align: center; width: 15%">Satuan</th>
        <th style="text-align: center; width: 15%">Harga</th>
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($purchase->details as $i => $detail): ?>
        <?php $productCategoryId = CHtml::value($detail, 'product_category_id'); ?>

        <?php if ($lastId !== $productCategoryId && $lastId !== ''): ?>
            <tr>
                <td colspan="8" style="border-top: thin solid ; background-color: azure;"></td>
            </tr>
        <?php endif; ?>

        <tr style="background-color: azure">

            <td><!--nama barang-->
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_category_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'productCategory.name')); ?>
            </td>

            <td style="text-align: center;"><!--weight-->
                <?php
                echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotalWeight', array('id' => $purchase->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_weight").html(data.totalWeight);
						}',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>

            <td style="text-align: center;"><!--satuan-->
                <?php echo CHtml::encode(CHtml::value($detail, 'productCategory.unit.name')); ?>
            </td>

            <td style="text-align: right;">
                <?php echo CHtml::activeTextField($detail, "[$i]unit_price"); ?>
                <?php //echo CHtml::encode(CHtml::value($detail, 'unit_price')); ?>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>
        </tr>
        <?php $lastId = $productCategoryId; ?>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight: bold">
            Total Berat
        </td>
        <td style="text-align: center; font-weight: bold">
            <span id="total_weight">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchase, 'totalWeight'))); ?>
            </span>
        </td>
        <td style="text-align:right; font-weight: bold">
            DP 1:
        </td>
        <td style="text-align: right; font-weight: bold">
            Rp.
            <?php echo CHtml::activeTextField($purchase->header, 'downpayment_1', array(
                'size' => 10,
                'maxLength' => 18
            )); ?>
        </td>
    </tr>
</table>

