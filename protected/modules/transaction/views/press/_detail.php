<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Jenis Bale</th>
        <th style="text-align: center">Berat Sortir</th>
        <th style="text-align: center; width: 15%">Jumlah Bale</th>
        <th style="text-align: center; width: 15%">Berat Bale</th>
        <th style="text-align: center; width: 15%">Satuan</th>
        <th style="text-align: center; width: 15%">Memo</th>
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($press->details as $i => $detail): ?>
        <?php $itemId = CHtml::value($detail, 'purchaseDetailItem.item_id'); ?>

        <?php if ($lastId !== $itemId && $lastId !== ''): ?>
            <tr>
                <td colspan="7" style="border-top: thin solid ; background-color: azure;"></td>
            </tr>
        <?php endif; ?>

        <tr style="background-color: azure">
            <!--product name-->
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]classify_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.name')); ?>
            </td>

            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.weight')); ?>
                <?php echo CHtml::hiddenField("weight_classify_$i", CHtml::value($detail, 'classifyDetail.weight')); ?>
            </td>

            <!--quantity-->
            <td style="text-align: center">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxlength' => 10,
                    'onchange' => '
							
							
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonTotal', array('id' => $press->header->id)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#total_weight").html(data.total_weight);
									$("#total_quantity").html(data.total_quantity);
								}
							});
						',
                ));
                ?>				
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>

            <!--quantity-->
            <td style="text-align: center">
                <?php
                echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxlength' => 10,
                    'onchange' => '
							if (parseFloat($(this).val()) > parseFloat($("#weight_classify_' . $i . '").val()))
								$(this).val($("#weight_classify_' . $i . '").val());
							
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonTotal', array('id' => $press->header->id)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#total_weight").html(data.total_weight);
									$("#total_quantity").html(data.total_quantity);
								}
							});
						',
                ));
                ?>				
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>

            <!--unit-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, "classifyDetail.product.unit.name")); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]memo"); ?>				
                <?php echo CHtml::error($detail, 'memo'); ?>
            </td>

        </tr>
        <?php $lastId = $itemId; ?>
    <?php endforeach; ?>

    <tr style="background-color: #60C4FF">
        <td style="font-weight: bold; text-align: right;">Total:</td>
        <td></td>
        <td style="font-weight: bold; text-align: center;">
            <span id="total_quantity">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($press, 'totalQuantity'))); ?>
            </span>
        </td>
        <td style="font-weight: bold; text-align: center;">
            <span id="total_weight">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($press, 'totalWeight'))); ?>
            </span>
        </td>
        <td></td>
        <td></td>
    </tr>
</table>
