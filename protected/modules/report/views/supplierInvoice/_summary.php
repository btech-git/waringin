<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 10% }
	.width1-2 { width: 10% }
	.width1-3 { width: 10% }
	.width1-4 { width: 10% }
	.width1-5 { width: 10% }
	.width1-6 { width: 10% }
	.width1-7 { width: 10% }
	.width1-8 { width: 10% }
	.width1-9 { width: 2%; text-align:right; }

	.width2-1 { width: 10% }
	.width2-2 { width: 10% }
	.width2-3 { width: 10% }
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
	<div style="font-size: larger">Laporan Supplier Faktur Pembelian</div>
	<div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
	<tr id="header1">
		<td colspan="10">
			<table>
				<tr>
					<th class="width1-1">Faktur Pembelian #</th>
					<th class="width1-2">Tanggal</th>
					<th class="width1-3">Catatan</th>
					<th class="width1-4">Amount</th>
					<th class="width1-5">Invoice #</th>
					<th class="width1-6">Tanggal Invoice</th>
					<th class="width1-7">Supplier</th>
					<th class="width1-9">&nbsp;</th>
					<th class="width1-8">Total Invoice</th>
				</tr>
			</table>
		</td>
		
	</tr>
	<?php foreach ($supplierInvoiceSummary->dataProvider->data as $header): ?>
	<tr class="items1">
		<td colspan="10">
			<table>
				<tr>
					<td class="width1-1" style="text-align: center;"><?php echo CHtml::encode($header->getCodeNumber(SupplierInvoice::CN_CONSTANT)); ?></td>
					<td class="width1-2" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
					<td class="width1-3" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
					<td class="width1-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($header, 'amount'))); ?></td>
					<td class="width1-5" style="text-align: center;"><?php echo CHtml::encode($header->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
					<td class="width1-6" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($header, 'purchaseInvoiceHeader.date'))); ?></td>
					<td class="width1-7" style="text-align: center;"><?php echo CHtml::encode(CHtml::value($header, 'purchaseInvoiceHeader.classifyHeader.receiveHeader.purchaseHeader.supplier.name')); ?></td>
					<td class="width1-9">Rp</th>
					<td class="width1-8" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($header, 'purchaseInvoiceHeader.grandTotal'))); ?></td>
				</tr>
			</table>
		</td>

	</tr>
 <?php endforeach; ?>
	
</table>