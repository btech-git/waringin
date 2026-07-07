<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center;">Jenis Bale</th>
		<th style="text-align: center;">Jumlah Bale</th>
		<th style="text-align: center;">Berat Bale</th>
		<th style="text-align: center;">Satuan</th>
		<th style="text-align: center; width: 5%"></th>
	</tr>
	<?php foreach ($press->detailProducts as $i=>$detail): ?>
		<tr style="background-color: azure">
			<!--jenis bale-->
			<td>
				<?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
				<?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?>
			</td>
			
			<!--quantity-->
			<td style="text-align: center;">
				<?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 20,
					'onchange' => CHtml::ajax(array(
						'type' => 'POST',
						'dataType' => 'JSON',
						'url' => CController::createUrl('ajaxJsonTotal', array('id' => $press->header->id, 'index' => $i)),
						'success' => 'function(data) {
                            $("#total_quantity_product").html(data.totalQuantityProduct);
						}',
					)),
				)); ?>
				<?php echo CHtml::error($detail, 'quantity'); ?>
			</td>
			
			<!--weight-->
			<td style="text-align: center;">
				<?php echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxLength' => 20,
					'onchange' => CHtml::ajax(array(
						'type' => 'POST',
						'dataType' => 'JSON',
						'url' => CController::createUrl('ajaxJsonTotal', array('id' => $press->header->id, 'index' => $i)),
						'success' => 'function(data) {
                            $("#total_weight_product").html(data.totalWeightProduct);
						}',
					)),
				)); ?>
				<?php echo CHtml::error($detail, 'weight'); ?>
			</td>
			
			<td style="text-align: center;"><!--satuan-->
				<?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?>
			</td>
			
			<td>
				<?php if ($detail->isNewRecord): ?>
					<?php
					echo CHtml::button('Delete', array(
						'onclick' => CHtml::ajax(array(
							'type' => 'POST',
							'url' => CController::createUrl('ajaxHtmlRemoveDetailProduct', array('id' => $press->header->id, 'index' => $i)),
							'update' => '#detail_product_div',
						)),
					));
					?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
		
	<tr style="background-color: aquamarine">
        <td style="text-align:right">
			Total
        </td>
		<td style="text-align: center;">
			<span id="total_quantity_product">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($press, 'totalQuantityProduct'))); ?>
			</span>
		</td>
		<td style="text-align: center;">
			<span id="total_weight_product">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($press, 'totalWeightProduct'))); ?>
			</span>
		</td>
		<td></td>
		<td></td>
    </tr>
</table>

