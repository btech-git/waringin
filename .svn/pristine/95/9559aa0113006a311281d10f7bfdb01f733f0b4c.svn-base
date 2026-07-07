<?php
	//$model as a PurchaseHeader model

$this->breadcrumbs=array(
	'Supplier Invoice'=>array('create'),
	'View',
); ?>

<style>
	table
	{
		margin-bottom: 0px;
	}
</style>

<h1>Supplier Invoice View<?php //echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		array(
			'label'=>'Supplier Invoice #',
			'value'=>$model->getCodeNumber(SupplierInvoice::CN_CONSTANT),
		),
		array(
			'label'=>'Tanggal',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($model, 'date'))),
		),
		array(
			'label'=>'Catatan',
			'value'=>CHtml::encode(CHtml::value($model, 'note')),
		),
		
	),
)); ?>
<br />

<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th style="text-align: center; width: 15%">Invoice #</th>
		<th style="text-align: center; width: 15%">Date</th>
		<th style="text-align: center; width: 15%">Supplier</th>
		<th style="text-align: center; width: 5%" colspan="2">Total Invoice</th>
	</tr>
	


	<tr style="background-color: azure">
			
		<td style="text-align: center;">
			<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_header')); ?>
				<?php echo CHtml::encode(isset($model->purchaseInvoiceHeader) 
					? $model->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT) 
					: ''); ?>
			<?php echo CHtml::closeTag('span'); ?>
		</td>
		
		<td style="text-align: center;">
			<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_date')); ?>
			<?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($model, 'purchaseInvoiceHeader.date'))); ?>
			<?php echo CHtml::closeTag('span'); ?>
		</td>
		
		<td style="text-align: center;">
			<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_supplier')); ?>
			<?php echo CHtml::encode(CHtml::value($model, 'purchaseInvoiceHeader.classifyHeader.receiveHeader.purchaseHeader.supplier.name')); ?>
			<?php echo CHtml::closeTag('span'); ?>
		</td>
		<td style="text-align: right;">Rp</td>
		<td style="text-align: center;">
			<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_total')); ?>
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($model, 'purchaseInvoiceHeader.grandTotalByUpdate'))); ?>
			<?php echo CHtml::closeTag('span'); ?>
		</td>
			
	</tr>
</table>

<br />
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('admin')); ?>
	<?php echo CHtml::link('Print', array('memo', 'id'=>$model->id), array('target'=>'_blank')); ?>
</div>
<br />
