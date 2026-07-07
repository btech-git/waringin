<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 10%">Barang Sampah</th>
        <th style="text-align: center; width: 10%">Berat</th>
        <th style="text-align: center; width: 10%">Satuan</th>
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($classify->wastes as $i => $detail): ?>
        <?php $productWasteId = CHtml::value($detail, 'product_waste_id'); ?>

        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_waste_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'productWaste.name')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]weight", array(
                    'size' => 5,
                    'maxlength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotalWeightWaste', array('id' => $classify->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_waste").html(data.totalWaste);
                            $("#grand_total").html(data.grandTotal);
                        }'
                    ))
                )); ?>
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>

            <td style="text-align: right">
                <?php echo CHtml::encode(CHtml::value($detail, 'productWaste.unit.name')); ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
