<table>
	<tr>
		<td>
			<?php echo CHtml::checkBox("Admin[roles][administrator]", CHtml::resolveValue($model, "roles[administrator]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'administrator')); ?>
			<?php echo CHtml::label('Administrator', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
		<td>
			<?php echo CHtml::checkBox("Admin[roles][master]", CHtml::resolveValue($model, "roles[master]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'master')); ?>
			<?php echo CHtml::label('Master', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
                <td>
			<?php echo CHtml::checkBox("Admin[roles][purchase]", CHtml::resolveValue($model, "roles[purchase]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'purchase')); ?>
			<?php echo CHtml::label('All Purchase', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
                <td>
			<?php echo CHtml::checkBox("Admin[roles][accounting]", CHtml::resolveValue($model, "roles[accounting]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'accounting')); ?>
			<?php echo CHtml::label('All Accounting', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
                
		<td>
			<?php echo CHtml::checkBox("Admin[roles][sale]", CHtml::resolveValue($model, "roles[sale]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'sale')); ?>
			<?php echo CHtml::label('All Sale', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
                
		<td>
			<?php echo CHtml::checkBox("Admin[roles][production]", CHtml::resolveValue($model, "roles[production]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'production')); ?>
			<?php echo CHtml::label('All Production', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
	</tr>
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Transaksi Bahan</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Order Pembelian Bahan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseCreate]", CHtml::resolveValue($model, "roles[purchaseCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseReport]", CHtml::resolveValue($model, "roles[purchaseReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseEdit]", CHtml::resolveValue($model, "roles[purchaseEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseEdit')); ?></td>
	</tr>
	<tr>
		<td>Penerimaan Bahan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveCreate]", CHtml::resolveValue($model, "roles[receiveCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveReport]", CHtml::resolveValue($model, "roles[receiveReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveEdit]", CHtml::resolveValue($model, "roles[receiveEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveEdit')); ?></td>
	</tr>
        
	<tr>
		<td>Sortir</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][classifyCreate]", CHtml::resolveValue($model, "roles[classifyCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'classifyCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][classifyReport]", CHtml::resolveValue($model, "roles[classifyReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'classifyReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][classifyEdit]", CHtml::resolveValue($model, "roles[classifyEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'classifyEdit')); ?></td>
	</tr>        
        
	<tr>
		<td>Rincian Laporan Pembelian</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceCreate]", CHtml::resolveValue($model, "roles[purchaseInvoiceCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceReport]", CHtml::resolveValue($model, "roles[purchaseInvoiceReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceEdit]", CHtml::resolveValue($model, "roles[purchaseInvoiceEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceEdit')); ?></td>
	</tr>             
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Transaksi Barang</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Order Pembelian Barang</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseItemCreate]", CHtml::resolveValue($model, "roles[purchaseItemCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseItemCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseItemReport]", CHtml::resolveValue($model, "roles[purchaseItemReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseItemReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseItemEdit]", CHtml::resolveValue($model, "roles[purchaseItemEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseItemEdit')); ?></td>
	</tr>
	<tr>
		<td>Penerimaan Barang</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveItemCreate]", CHtml::resolveValue($model, "roles[receiveItemCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveItemCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveItemReport]", CHtml::resolveValue($model, "roles[receiveItemReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveItemReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveItemEdit]", CHtml::resolveValue($model, "roles[receiveItemEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveItemEdit')); ?></td>
	</tr>
        
	<tr>
		<td>Rincian Laporan Pembelian Barang</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceItemCreate]", CHtml::resolveValue($model, "roles[purchaseInvoiceItemCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceItemCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceItemReport]", CHtml::resolveValue($model, "roles[purchaseInvoiceItemReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceItemReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceItemEdit]", CHtml::resolveValue($model, "roles[purchaseInvoiceItemEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceItemEdit')); ?></td>
	</tr>             
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Pembelian</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
        
	<tr>
		<td>Pembayaran Pembelian</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentCreate]", CHtml::resolveValue($model, "roles[purchasePaymentCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentReport]", CHtml::resolveValue($model, "roles[purchasePaymentReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentEdit]",   CHtml::resolveValue($model, "roles[purchasePaymentEdit]"),   array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentEdit')); ?></td>
	</tr>
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Penjualan</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Order Penjualan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleCreate]", CHtml::resolveValue($model, "roles[saleCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleReport]", CHtml::resolveValue($model, "roles[saleReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleEdit]", CHtml::resolveValue($model, "roles[saleEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleEdit')); ?></td>
	</tr>
        
	<tr>
		<td>Penerimaan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryCreate]", CHtml::resolveValue($model, "roles[deliveryCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryReport]", CHtml::resolveValue($model, "roles[deliveryReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryEdit]", CHtml::resolveValue($model, "roles[deliveryEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryEdit')); ?></td>
	</tr>

        <tr>
		<td>Return Penjualan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleReturnCreate]", CHtml::resolveValue($model, "roles[saleReturnCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleReturnCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleReturnReport]", CHtml::resolveValue($model, "roles[saleReturnReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleReturnReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleReturnEdit]", CHtml::resolveValue($model, "roles[saleReturnEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleReturnEdit')); ?></td>
	</tr>        
	
        <tr>
		<td>Tanda Terima Penjualan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleReceiptCreate]", CHtml::resolveValue($model, "roles[saleReceiptCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleReceiptCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleReceiptReport]", CHtml::resolveValue($model, "roles[saleReceiptReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleReceiptReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleReceiptEdit]", CHtml::resolveValue($model, "roles[saleReceiptEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleReceiptEdit')); ?></td>
	</tr>             
        
	<tr>
		<td>Pelunasan Penjualan</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][salePaymentCreate]", CHtml::resolveValue($model, "roles[salePaymentCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'salePaymentCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][salePaymentReport]", CHtml::resolveValue($model, "roles[salePaymentReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'salePaymentReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][salePaymentEdit]", CHtml::resolveValue($model, "roles[salePaymentEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'salePaymentEdit')); ?></td>
	</tr>         
</table>


<table>
	<tr>
		<th style="text-align: center; width: 50%">Kas/Bank</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Pengeluaran Kas/Bank</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseCreate]", CHtml::resolveValue($model, "roles[expenseCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseReport]", CHtml::resolveValue($model, "roles[expenseReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseEdit]",   CHtml::resolveValue($model, "roles[expenseEdit]"),   array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseEdit')); ?></td>
	</tr>
	<tr>
		<td>Penerimaan Kas/Bank</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositCreate]", CHtml::resolveValue($model, "roles[depositCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositReport]", CHtml::resolveValue($model, "roles[depositReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositEdit]",   CHtml::resolveValue($model, "roles[depositEdit]"),   array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositEdit')); ?></td>
	</tr>     
        
	<tr>
		<td>Jurnal Umum</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][journalVourcherCreate]", CHtml::resolveValue($model, "roles[journalVourcherCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'journalVourcherCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][journalVourcherReport]", CHtml::resolveValue($model, "roles[journalVourcherReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'journalVourcherReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][journalVourcherEdit]",   CHtml::resolveValue($model, "roles[journalVourcherEdit]"),   array('id'=>'Admin_roles_' . $counter++, 'value'=>'journalVourcherEdit')); ?></td>
	</tr>           
	
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Production</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Press</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][pressCreate]", CHtml::resolveValue($model, "roles[pressCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'pressCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][pressReport]", CHtml::resolveValue($model, "roles[pressReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'pressReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][pressEdit]", CHtml::resolveValue($model, "roles[pressEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'pressEdit')); ?></td>
	</tr>
	<tr>
		<td>Bon Permintaan Bahan Baku</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionRequestCreate]", CHtml::resolveValue($model, "roles[productionRequestCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionRequestCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionRequestReport]", CHtml::resolveValue($model, "roles[productionRequestReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionRequestReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionRequestEdit]", CHtml::resolveValue($model, "roles[productionRequestEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionRequestEdit')); ?></td>
	</tr>        
	<tr>
		<td>Bukti Pengiriman Bahan Produksi</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionMaterialCreate]", CHtml::resolveValue($model, "roles[productionMaterialCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionMaterialCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionMaterialReport]", CHtml::resolveValue($model, "roles[productionMaterialReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionMaterialReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionMaterialEdit]", CHtml::resolveValue($model, "roles[productionMaterialEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionMaterialEdit')); ?></td>
	</tr>
	<tr>
		<td>Bukti Penerimaan Barang Jadi</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionReceiveCreate]", CHtml::resolveValue($model, "roles[productionReceiveCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionReceiveCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionReceiveReport]", CHtml::resolveValue($model, "roles[productionReceiveReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionReceiveReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][productionReceiveEdit]", CHtml::resolveValue($model, "roles[productionReceiveEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'productionReceiveEdit')); ?></td>
	</tr>
	<tr>
		<td>Penyesuaian Bahan Baku</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][adjustmentMaterialCreate]", CHtml::resolveValue($model, "roles[adjustmentMaterialCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'adjustmentMaterialCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][adjustmentMaterialReport]", CHtml::resolveValue($model, "roles[adjustmentMaterialReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'adjustmentMaterialReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][adjustmentMaterialEdit]", CHtml::resolveValue($model, "roles[adjustmentMaterialEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'adjustmentMaterialEdit')); ?></td>
	</tr>
	<tr>
		<td>Penyesuaian Barang Jadi</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][adjustmentFinishedGoodsCreate]", CHtml::resolveValue($model, "roles[adjustmentFinishedGoodsCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'adjustmentFinishedGoodsCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][adjustmentFinishedGoodsReport]", CHtml::resolveValue($model, "roles[adjustmentFinishedGoodsReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'adjustmentFinishedGoodsReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][adjustmentFinishedGoodsEdit]", CHtml::resolveValue($model, "roles[adjustmentFinishedGoodsEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'adjustmentFinishedGoodsEdit')); ?></td>
	</tr>        
</table>
