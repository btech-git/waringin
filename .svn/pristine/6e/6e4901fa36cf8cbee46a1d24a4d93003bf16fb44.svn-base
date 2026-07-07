
<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Supplier</th>
		<th style="text-align: center; width: 5%">Harga</th>
		<th style="text-align: center; width: 5%"></th>
	</tr>
	
	<?php foreach ($model->productSupplier as $i => $detail): ?>
		<tr style="background-color: azure">
			<td>
				<?php echo CHtml::activeHiddenField($detail, "[$i]supplier_id"); ?>
				<?php echo CHtml::encode(CHtml::value($detail, 'supplier.name')); ?>
			</td>
			
			<td>
				<?php echo CHtml::activeTextField($detail, "[$i]unit_price", array('size' => 5, 'maxLength' => 20,
					
				)); ?>
				<?php echo CHtml::error($detail, 'unit_price'); ?>
			</td>
			
			
			<td>
				<?php if ($detail->isNewRecord): ?>
					<?php
					echo CHtml::button('Delete', array(
						'onclick' => CHtml::ajax(array(
							'type' => 'POST',
							'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $model->product->id, 'index' => $i)),
							'update' => '#detail_div',
						)),
					));
					?>
				<?php //else: ?>
					<?php //echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
				<?php endif; ?>
			</td>
		</tr>
	<?php endforeach; ?>
	
</table>
