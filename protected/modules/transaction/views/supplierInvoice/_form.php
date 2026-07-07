<div class="form">

<?php echo CHtml::beginForm(); ?>
	<?php echo CHtml::errorSummary($supplierInvoice->header, ''); ?>
	<div class="container">
		<div class="span-12">
			<div class="row">
				<?php echo CHtml::label('Supplier Invoice #', false); ?>
				<?php echo CHtml::encode($supplierInvoice->header->getCodeNumber(SupplierInvoice::CN_CONSTANT)); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Tanggal', false); ?>
				<?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model'=>$supplierInvoice->header,
					'attribute'=>'date',
					// additional javascript options for the date picker plugin
					'options'=>array(
						'dateFormat'=>'yy-mm-dd',
					),
					'htmlOptions'=>array(
						'readonly'=>true,
					),
				)); ?>
				<?php echo CHtml::error($supplierInvoice->header, 'date'); ?>
			</div>
			
			
			
			<div class="row">
				<?php echo CHtml::label('Catatan', ''); ?>
				<?php echo CHtml::activeTextArea($supplierInvoice->header, 'note', array('rows'=>5, 'cols'=>30)); ?>
				<?php echo CHtml::error($supplierInvoice->header, 'note'); ?>
			</div>
		</div>

		<div class="span-12 last">
			<?php if ($supplierInvoice->header->isNewRecord): ?>
				<div class="row">
					<?php echo CHtml::label('Purchase Invoice #', ''); ?>
					<?php echo CHtml::activeTextField($supplierInvoice->header, 'purchase_invoice_header_id', 
						array(
							'readonly'=>true, 
							'onclick'=>'$("#purchase-invoice-header-dialog").dialog("open"); return false;',
							'onkeypress'=>'if (event.keyCode == 13) { $("#purchase-invoice-header-dialog").dialog("open"); return false; }'
						)); ?>
					<?php echo CHtml::error($supplierInvoice->header,'purchase_invoice_header_id'); ?>

					<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
						'id'=>'purchase-invoice-header-dialog',
						// additional javascript options for the dialog plugin
						'options'=>array(
							'title'=>'Purchase Invoice',
							'autoOpen'=>false,
							'width'=>'auto',
							'modal'=>true,
						),
					)); ?>
					<?php $this->widget('zii.widgets.grid.CGridView', array(
						'id'=>'purchase-invoice-header-grid',
						'dataProvider'=>$purchaseInvoiceHeaderDataProvider,
						'filter'=>$purchaseInvoiceHeader,
						'selectionChanged'=>'js:function(id) {
							$("#'.CHtml::activeId($supplierInvoice->header, 'purchase_invoice_header_id').'").val($.fn.yiiGridView.getSelection(id));
							$("#purchase-invoice-header-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#purchase_invoice_header").html("");
								$("#purchase_invoice_date").html("");
								$("#purchase_invoice_supplier").html("");
								$("#purchase_invoice_total").html("");
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "'.CController::createUrl('ajaxJsonPurchaseInvoiceHeader').'",
									data: $("form").serialize(),
									success: function(data) {
										$("#purchase_invoice_header").html(data.purchaseInvoiceHeader);
										$("#purchase_invoice_date").html(data.purchaseInvoiceDate);
										$("#purchase_invoice_supplier").html(data.purchaseInvoiceSupplier);
										$("#purchase_invoice_total").html(data.purchaseInvoiceTotal);
									},
								});
							}

	
						}',
						'columns' => array(
							array(
								'name' => 'cn_ordinal',
								'header' => 'Purchase Invoice #',
								'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoiceHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
											'<div style="display: inline-block"> &nbsp; /' . PurchaseInvoiceHeader::CN_CONSTANT . '/ &nbsp; </div>' .
											'<div style="display: inline-block">' . CHtml::activeDropDownList($purchaseInvoiceHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
											'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
											'<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoiceHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
								'value' => '$data->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)',
								'htmlOptions' => array('style' => 'width: 200px'),
							),
							array(
								'header' => 'Tanggal',
								'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
							),
							'classifyHeader.receiveHeader.purchaseHeader.supplier.company',
							'note'
						),
					));?>
					<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
				</div>
			<?php endif; ?>
			
			
		</div>
	</div>

	<hr />

	<div class="row">
		<?php echo CHtml::error($supplierInvoice->header, 'error'); ?>
	</div>
	
	<div>
		<?php $this->renderPartial('_detail', array('supplierInvoice'=>$supplierInvoice)); ?>
	</div>
	
	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name'=>'Submit', 'confirm'=>'Are you sure you want to save?')); ?>
	</div>

<?php echo CHtml::endForm(); ?>
</div><!-- form -->