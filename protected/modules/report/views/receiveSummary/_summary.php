<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 15% }
	.width1-5 { width: 20% }
	.width1-6 { width: 10% }
	.width1-7 { width: 10% }

	.width2-1 { width: 10% }
	.width2-2 { width: 10%; text-align:center; }
	.width2-3 { width: 10%; text-align:center; }
	.width2-4 { width: 10% }
	.width2-5 { width: 10% }
	.width2-6 { width: 10% }
	.width2-7 { width: 10% }
	.width2-8 { width: 10% }
	.width2-9 { width: 10% }
	.width2-10 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
	<div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
	<div style="font-size: larger">Laporan Penerimaan Bahan</div>
	<div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
	<tr id="header1">
		<th class="width1-1" style="border-bottom: 2px solid;">Penerimaan #</th>
		<th class="width1-2" style="border-bottom: 2px solid;">Tanggal</th>
		<th class="width1-3" style="border-bottom: 2px solid;">PO #</th>
		<th class="width1-4" style="border-bottom: 2px solid;">Tanggal PO</th>
		<th class="width1-5" style="border-bottom: 2px solid;">Supplier</th>
		<th class="width1-7" style="border-bottom: 2px solid;">Total Berat</th>
		<th class="width1-6" style="border-bottom: 2px solid;">Catatan</th>
	</tr>
	<?php foreach ($receiveSummary->dataProvider->data as $header): ?>
		<tr class="items1">
			<td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT)); ?></td>
			<td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
			<td class="width1-3"><?php echo CHtml::encode($header->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)); ?></td>
			<td class="width1-4"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->purchaseHeader->date))); ?></td>
			<td class="width1-5" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'purchaseHeader.supplier.company')); ?></td>
			<td class="width1-7" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->total));  ?></td>
			<td class="width1-6" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
		</tr>
        <?php endforeach; ?>
		<tr>
			<td class="width1-1" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="5">TOTAL BERAT PENERIMAAN</td>
			<td class="width1-5" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', ceil($this->reportGrandTotal($receiveSummary->dataProvider)))); ?></td>
			<td class="width1-1" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small"></td>
		</tr>
</table>