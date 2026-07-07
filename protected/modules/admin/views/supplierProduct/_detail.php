
<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center">Product Category</th>
		<th style="text-align: center; width: 5%">Harga</th>
	</tr>
	
	<?php foreach ($supplier->details as $i => $detail): ?>
		<tr style="background-color: azure">
			<td>
				<?php echo CHtml::activeHiddenField($detail, "[$i]product_category_id"); ?>
				<?php echo CHtml::encode(CHtml::value($detail, 'productCategory.name')); ?>
			</td>
			
			<td>
				<?php echo CHtml::activeTextField($detail, "[$i]unit_price"); ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>
