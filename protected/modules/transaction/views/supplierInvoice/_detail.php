<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center; width: 15%"">Invoice #</th>
		<th style="text-align: center; width: 15%">Date</th>
		<th style="text-align: center; width: 15%">Supplier</th>
		<th style="text-align: center; width: 5%" colspan="2">Total Invoice</th>
	</tr>
	


	<tr style="background-color: azure">
			
		<td style="text-align: center;">
			<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_header')); ?>
				<?php echo CHtml::encode(isset($supplierInvoice->header->purchaseInvoiceHeader) 
					? $supplierInvoice->header->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT) 
					: ''); ?>
			<?php echo CHtml::closeTag('span'); ?>
		</td>
		
		<td style="text-align: center;">
			<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_date')); ?>
			<?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($supplierInvoice->header, 'purchaseInvoiceHeader.date'))); ?>
			<?php echo CHtml::closeTag('span'); ?>
		</td>
		
		<td style="text-align: center;">
			<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_supplier')); ?>
			<?php echo CHtml::encode(CHtml::value($supplierInvoice->header, 'purchaseInvoiceHeader.classifyHeader.receiveHeader.purchaseHeader.supplier.name')); ?>
			<?php echo CHtml::closeTag('span'); ?>
		</td>
		
		<td style="text-align: right;">Rp</td>
		<td style="text-align: center;">
			<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_total')); ?>
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($supplierInvoice->header, 'purchaseInvoiceHeader.grandTotalByUpdateForSupplierInvoice'))); ?>
			<?php echo CHtml::closeTag('span'); ?>
		</td>
			
	</tr>
</table>

