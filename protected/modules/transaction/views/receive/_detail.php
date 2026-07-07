<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Bahan</th>
<!--		<th style="text-align: center; width: 15%">Weight Order</th>
        <th style="text-align: center; width: 10%">Belum Terima</th>-->
        <th style="text-align: center; width: 15%">Berat Terima</th>
        <th style="text-align: center; width: 15%">Satuan</th>
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($receive->details as $i => $detail): ?>
        <?php $productCategoryId = CHtml::value($detail, 'product_category_id'); ?>

        <?php if ($lastId !== $productCategoryId && $lastId !== ''): ?>
            <tr>
                <td colspan="7" style="border-top: thin solid ; background-color: azure;"></td>
            </tr>
        <?php endif; ?>

        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_category_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'productCategory.name')); ?>
            </td>

                        <!--			<td style="text-align: center">
            <?php // echo CHtml::encode(CHtml::value($detail, 'purchaseDetail.weight')); ?>
                        </td>

                        <td style="text-align: center">
            <?php // echo CHtml::encode(CHtml::value($detail, 'purchaseQuantityRemaining')); ?>
            <?php // echo CHtml::hiddenField("purchase_weight_{$i}", CHtml::value($detail, 'purchaseQuantityRemaining')); ?>
                        </td>-->

            <td style="text-align: center">
                <?php if ($receive->header->isNewRecord): ?>
                    <?php
                    echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxlength' => 10,
                        'onchange' => '
							if (parseInt($(this).val()) > parseInt($("#purchase_weight_' . $i . '").val())) 
								$(this).val($("#purchase_weight_' . $i . '").val());
									
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonTotal', array('id' => $receive->header->id)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#total").html(data.total);
								}
							});
						',
                    ));
                    ?>
                <?php else: //update doesn't have javascript validation'?>
                    <?php echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxlength' => 10,
                        'onchange' => '
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonTotal', array('id' => $receive->header->id)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#total").html(data.total);
								}
							});
						')); ?>
                <?php endif; ?>

                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'productCategory.unit.name')); ?>
            </td>

            <!--
                                    <td>
            <?php //if ($detail->isNewRecord): ?>
            <?php
            //echo CHtml::button('Delete', array(
//						'onclick'=>CHtml::ajax(array(
//							'type'=>'POST',
//							'url'=>CController::createUrl('ajaxHtmlRemoveDetail', array('id'=>$receive->header->id, 'index'=>$i)),
//							'update'=>'#detail_div',
//						)),
//					)); 
            ?>
            <?php //else:  ?>
            <?php //echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL));  ?>
            <?php //endif; ?>
                                    </td>
            -->
        </tr>
        <?php $lastId = $productCategoryId; ?>
    <?php endforeach; ?>

    <tr style="background-color: #60C4FF">
        <td style="font-weight: bold; text-align: right;">Total:</td>
        <td style="font-weight: bold; text-align: center;">
            <span id="total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($receive, 'total'))); ?>
            </span>
        </td>
        <td></td>
    </tr>
</table>
