<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Nama Barang</th>
		<th style="text-align: center">Satuan</th>
		<th style="text-align: center">Jumlah </th>
		<th style="text-align: center">Berat </th>
		<th style="text-align: center">Memo</th>
		<th style="text-align: center"></th>
	</tr>
	<?php foreach ($productionReceive->details as $i=>$detail): ?>
	
        <tr style="background-color: azure">
			<td style="width: auto">
				<?php echo CHtml::activeHiddenField($detail, "[$i]item_id"); ?>
				<?php echo CHtml::encode(CHtml::value($detail, 'item.name')); ?>
			</td>
			<td style="text-align: center; width: 10%">
				<?php echo CHtml::encode(CHtml::value($detail, 'item.unit.name')); ?>
			</td>
		
			<td style="text-align:center; width: 15%">
				<?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size'=>5, 'maxlength'=>10, 
				 'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => 'JSON',
							'url' => CController::createUrl('ajaxJsonTotal', array('id' => $productionReceive->header->id, 'index' => $i)),
							'success' => 'function(data) {
								$("#totalQuantity").html(data.totalQuantity);
								$("#totalWeight").html(data.totalWeight);
							}',
						)),
				)); ?>
				<?php echo CHtml::error($detail, 'quantity'); ?>
			</td>
		
			<td style="text-align:center; width: 15%">
				<?php echo CHtml::activeTextField($detail, "[$i]weight", array('size'=>5, 'maxlength'=>10, 
				 'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => 'JSON',
							'url' => CController::createUrl('ajaxJsonTotal', array('id' => $productionReceive->header->id, 'index' => $i)),
							'success' => 'function(data) {
								$("#totalQuantity").html(data.totalQuantity);
								$("#totalWeight").html(data.totalWeight);
							}',
						)),
				)); ?>
				<?php echo CHtml::error($detail, 'weight'); ?>
			</td>
			<td style="text-align:center; width: 15%">
				<?php echo CHtml::activeTextField($detail, "[$i]memo"); ?>
				<?php echo CHtml::error($detail, 'memo'); ?>
			</td>
			
			<td style="width: 5%">
				<?php if ($detail->isNewRecord): ?>
					<?php echo CHtml::button('Delete', array(
						'onclick'=>CHtml::ajax(array(
							'type'=>'POST',
							'url'=>CController::createUrl('ajaxHtmlRemoveProduct', array('id'=>$productionReceive->header->id, 'index'=>$i)),
							'update'=>'#detail_div',
						)),
					)); ?>
				<?php else: ?>
					<?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
				<?php endif; ?>
			</td>
        </tr>
	<?php endforeach; ?>
		<tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight:  bold;" colspan="2">
			Total
        </td>
		<td style="text-align: center;font-weight:  bold;">
			<span id="totalQuantity">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($productionReceive->header, 'totalQuantity'))); ?>
			</span>
		</td>
		<td style="text-align: center;font-weight:  bold;">
			<span id="totalWeight">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($productionReceive->header, 'totalWeight'))); ?>
			</span>
		</td>
		<td></td>
		<td></td>
	</tr>
</table>
