<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 15%">Quantity</th>
        <th style="text-align: center; width: 15%">Satuan</th>
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($receiveItem->details as $i => $detail): ?>
        <?php $itemId = CHtml::value($detail, 'purchaseDetailItem.item_id'); ?>

        <?php if ($lastId !== $itemId && $lastId !== ''): ?>
            <tr>
                <td colspan="7" style="border-top: thin solid ; background-color: azure;"></td>
            </tr>
        <?php endif; ?>

        <tr style="background-color: azure">
            <!--product name-->
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]purchase_detail_item_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.product_name')); ?>
            </td>

<!--            <td style="text-align: center">
                <?php /*echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.quantity')); ?>
                <?php echo CHtml::hiddenField("quantity_order_$i", CHtml::value($detail, 'purchaseDetailItem.quantity')); */?>
            </td>-->

            <!--quantity receive-->
            <td style="text-align: center">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxlength' => 10,
                    'onchange' => '
							if (parseInt($(this).val()) > parseInt($("#quantity_order_' . $i . '").val()))
								$(this).val($("#quantity_order_' . $i . '").val());
							
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonTotal', array('id' => $receiveItem->header->id)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#total").html(data.total);
								}
							});
						',
                ));
                ?>				
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>

            <!--unit-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.unit.name')); ?>
            </td>

        </tr>
        <?php $lastId = $itemId; ?>
    <?php endforeach; ?>

    <tr style="background-color: #60C4FF">
        <td style="font-weight: bold; text-align: right;">Total:</td>
        <td style="font-weight: bold; text-align: center;">
            <span id="total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($receiveItem, 'total'))); ?>
            </span>
        </td>
        <td></td>
    </tr>
</table>
