<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 20%">Kategori</th>
        <th style="text-align: center; width: 15%">Berat</th>
        <th style="text-align: center; width: 10%">Satuan</th>
        <!--		<th style="text-align: center; width: 10%"></th>-->
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($classify->details as $i => $detail): ?>
        <?php $productCategoryId = CHtml::value($detail, 'product.product_category_id'); ?>

        <?php if ($lastId !== $productCategoryId && $lastId !== ''): ?>
            <tr>
                <td colspan="7" style="border-top: thin solid ; background-color: azure;"></td>
            </tr>
        <?php endif; ?>

        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?>
            </td>



            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.productCategory.name')); ?>
            </td>

            <td style="text-align: center">
                <?php
                echo CHtml::activeTextField($detail, "[$i]weight", array(
                    'size' => 5,
                    'maxlength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotalWeightDetail', array(
                            'id' => $classify->header->id,
                            'productCategoryIdTop' => CHtml::value($detail, 'product.product_category_id'))),
                        'success' => 'function(data) {
                                $("#total_weight_detail_' . CHtml::value($detail, 'product.product_category_id') . '").html(data.totalWeight);
                                $("#grand_total").html(data.grandTotal);
                        }'
                    ))
                ));
                ?>
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, "product.unit.name")); ?>
            </td>
        </tr>


        <?php if ($lastId != $productCategoryId || $lastId == ''): ?>
            <?php $lastId = $productCategoryId; ?>
        <?php endif; ?>

    <?php endforeach; ?>
</table>
