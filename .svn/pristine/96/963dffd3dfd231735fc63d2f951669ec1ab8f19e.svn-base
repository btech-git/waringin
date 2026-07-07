<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center">Kategori</th>
        <th style="text-align: center">Jumlah</th>
        <th style="text-align: center">Berat</th>
        <th style="text-align: center">Satuan</th>
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($productionRequest->details as $i => $detail): ?>

        <?php $productCategoryId = CHtml::value($detail, 'product.product_category_id_top'); ?>

        <?php if ($lastId !== $productCategoryId && $lastId !== ''): ?>
            <tr>
                <td colspan="7" style="border-top: thin solid ; background-color: azure;"></td>
            </tr>
        <?php endif; ?>

        <tr style="background-color: azure">
            <td style="width: auto">
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.productCategoryIdTop.name')); ?>
            </td>

            <td style="text-align: center; width: 10%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 7, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $productionRequest->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#totalQuantity").html(data.totalQuantity);
							$("#totalWeight").html(data.totalWeight);
                        }',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>

            <td style="text-align: center; width: 15%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 10, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $productionRequest->header->id)),
                        'success' => 'function(data) {
                            $("#totalQuantity").html(data.totalQuantity);
							$("#totalWeight").html(data.totalWeight);
                        }',
                    )),
                ));
                ?>

                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>
            <td style="text-align: center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?>
            </td>

        </tr>
        <?php if ($lastId != $productCategoryId || $lastId == ''): ?>
            <?php $lastId = $productCategoryId; ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight:  bold;" colspan="2">
            Total
        </td>
        <td style="text-align: center;font-weight:  bold;">
            <span id="totalQuantity">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($productionRequest->header, 'totalQuantity'))); ?>
            </span>
        </td>
        <td style="text-align: center;font-weight:  bold;">
            <span id="totalWeight">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($productionRequest->header, 'totalWeight'))); ?>
            </span>
        </td>
        <td></td>
    </tr>

</table>