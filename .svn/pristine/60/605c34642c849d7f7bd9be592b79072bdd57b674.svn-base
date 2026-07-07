<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 15%">Quantity Order</th>
        <th style="text-align: center; width: 15%">Belum Kirim</th>
        <th style="text-align: center; width: 15%">Quantity Kirim</th>
        <th style="text-align: center; width: 15%">Berat</th>
        <th style="text-align: center; width: 15%">Satuan</th>
    </tr>

    <?php foreach ($delivery->details as $i => $detail): ?>

        <tr style="background-color: azure">
            <!--product name-->
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]sale_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.name')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.quantity')); ?>

            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleQuantityRemaining')); ?>
                <?php echo CHtml::hiddenField("quantity_order_$i", CHtml::value($detail, 'saleQuantityRemaining')); ?>
            </td>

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
								url: "' . CController::createUrl('ajaxJsonTotal', array('id' => $delivery->header->id)) . '",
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

            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxlength' => 10,
                )); ?>				
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>

            <!--unit-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.unit.name')); ?>
            </td>

        </tr>

    <?php endforeach; ?>

    <tr style="background-color: #60C4FF">
        <td style="font-weight: bold; text-align: right;">Total:</td>
        <td style="font-weight: bold; text-align: center;"></td>
        <td style="font-weight: bold; text-align: center;"></td>
        <td style="font-weight: bold; text-align: center;">
            <span id="total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($delivery, 'total'))); ?>
            </span>
        </td>
        <td></td>
        <td></td>
    </tr>
</table>
