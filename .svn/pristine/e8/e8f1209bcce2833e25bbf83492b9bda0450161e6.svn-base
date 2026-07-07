<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 15% }
	.width1-3 { width: 20% }
	.width1-4 { width: 15% }
	.width1-5 { width: 10% }
	.width1-6 { width: 10% }
	.width1-7 { width: 10% }
	.width1-8 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
	<div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
	<div style="font-size: larger">Laporan Barang Press</div>
	<div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
	<tr id="header1">
		<th class="width1-1" style="border-bottom: 2px solid;">Penjualan #</th>
		<th class="width1-2" style="border-bottom: 2px solid;" >Tanggal</th>
		<th class="width1-3" style="border-bottom: 2px solid;">Sortir #</th>
		<th class="width1-4" style="border-bottom: 2px solid;">Tanggal Sortir</th>
		<th class="width1-5" style="border-bottom: 2px solid;">Supplier</th>
		<th class="width1-7" style="border-bottom: 2px solid;">Total Bale</th>
		<th class="width1-8" style="border-bottom: 2px solid;">Total Berat</th>
		<th class="width1-6" style="border-bottom: 2px solid;">Catatan</th>
	</tr>
	<?php foreach ($pressSummary->dataProvider->data as $header): ?>
		<tr class="items1">
			<td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(PressHeader::CN_CONSTANT)); ?></td>
			<td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
			<td class="width1-3"><?php echo CHtml::encode($header->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)); ?></td>
			<td class="width1-4"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->classifyHeader->date))); ?></td>
			<td class="width1-5" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'classifyHeader.receiveHeader.purchaseHeader.supplier.name')); ?></td>
			<td class="width1-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalQuantity));  ?></td>
			<td class="width1-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalWeight));  ?></td>
			<td class="width1-6" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
		</tr>
        <?php endforeach; ?>
</table>