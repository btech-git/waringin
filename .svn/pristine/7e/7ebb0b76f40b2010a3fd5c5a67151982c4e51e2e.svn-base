<div class="form">

	<?php echo CHtml::beginForm(); ?>
	<?php echo CHtml::errorSummary($purchaseInvoiceItem->header); ?>
	<div class="container">
		<div class="span-12">
			<div class="row">
				<?php echo CHtml::label('Purchase Invoice Item #', false); ?>
				<?php echo CHtml::encode($purchaseInvoiceItem->header->getCodeNumber(PurchaseInvoiceItem::CN_CONSTANT)); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Tanggal', false); ?>
				<?php
					$this->widget('zii.widgets.jui.CJuiDatePicker', array(
						'model' => $purchaseInvoiceItem->header,
						'attribute' => 'date',
						// additional javascript options for the date picker plugin
						'options' => array(
							'dateFormat' => 'yy-mm-dd',
						),
						'htmlOptions' => array(
							'readonly' => true,
						),
					));
				?>
				<?php echo CHtml::error($purchaseInvoiceItem->header, 'date'); ?>
			</div>
			
			<div class="row">
				<?php echo CHtml::label('Jatuh Tempo', false); ?>
				<?php
					$this->widget('zii.widgets.jui.CJuiDatePicker', array(
						'model' => $purchaseInvoiceItem->header,
						'attribute' => 'due_date',
						// additional javascript options for the date picker plugin
						'options' => array(
							'dateFormat' => 'yy-mm-dd',
						),
						'htmlOptions' => array(
							'readonly' => true,
						),
					));
				?>
				<?php echo CHtml::error($purchaseInvoiceItem->header, 'due_date'); ?>
			</div>
			
			<div class="row">
				<?php echo CHtml::label('Catatan', ''); ?>
				<?php echo CHtml::activeTextArea($purchaseInvoiceItem->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
				<?php echo CHtml::error($purchaseInvoiceItem->header, 'note'); ?>
			</div>
		</div>

		<div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Receive #', ''); ?>
					<?php echo CHtml::activeTextField($purchaseInvoiceItem->header, 'receive_header_id', array('readonly' => true, 'onclick' => '$("#receive-header-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#receive-header-dialog").dialog("open"); return false; }')); ?>
					<?php echo CHtml::openTag('span', array('id' => 'receive_header_code_number')); ?>
						<?php echo CHtml::encode(($receiveHeader === null) ? '' : $receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM)); ?>
					<?php echo CHtml::closeTag('span'); ?>
					<?php echo CHtml::error($purchaseInvoiceItem->header,'receive_header_id'); ?>
            </div>
			
			<div class="row">
				<?php echo CHtml::label('Tanggal', ''); ?>
				<span id="receive_header_date">
					<?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', 
						CHtml::value($purchaseInvoiceItem->header, 'receiveHeader.date'))); ?>
				</span>
			</div>
			
			<div class="row">
				<?php echo CHtml::label('Note', ''); ?>
				<span id="receive_header_note">
					<?php echo CHtml::encode(CHtml::value($purchaseInvoiceItem->header, 'receiveHeader.note')); ?>
				</span>
			</div>
		</div>
	</div>

	<hr />

	<div class="row">
		<?php echo CHtml::error($purchaseInvoiceItem->header, 'error'); ?>
	</div>
	
	<div id="detail_div">
		<?php $this->renderPartial('_detail', array('purchaseInvoiceItem' => $purchaseInvoiceItem)); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?', 'class' => 'btn_blue')); ?>
	</div>

	<?php echo CHtml::endForm(); ?>

</div><!-- form -->


<?php
$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
	'id' => 'receive-header-dialog',
	// additional javascript options for the dialog plugin
	'options' => array(
		'title' => 'Receive Header',
		'autoOpen' => false,
		'width' => 'auto',
		'modal' => true,
	),
));
?>
	<?php
	$this->widget('zii.widgets.grid.CGridView', array(
		'id' => 'receive-header-grid',
		'dataProvider' => $receiveHeaderDataProvider,
		'filter' => $receiveHeader,
		'selectionChanged' => 'js:function(id) {
			$("#'.CHtml::activeId($purchaseInvoiceItem->header, 'receive_header_id').'").val($.fn.yiiGridView.getSelection(id));
			$("#receive-header-dialog").dialog("close");
			if ($.fn.yiiGridView.getSelection(id) == "")
			{
				$("#receive_header_code_number").html("");
				$("#receive_header_date").html("");
				$("#receive_header_note").html("");
			}
			else
			{
				$.ajax({
					type: "POST",
					dataType: "JSON",
					url: "' . CController::createUrl('AjaxJsonReceive', array('id' => $purchaseInvoiceItem->header->id)) . '",
					data: $("form").serialize(),
					success: function(data) {
						$("#receive_header_code_number").html(data.receiveHeaderCodeNumber);
						$("#receive_header_date").html(data.receiveHeaderDate);
						$("#receive_header_note").html(data.receiveHeaderNote);
					},
				});
			}
			$.ajax({
				type: "POST",
				url: "' . CController::createUrl('ajaxHtmlShowReceive' ,array('id' => $purchaseInvoiceItem->header->id)) . '",
				data: $("form").serialize(),
				success: function(html) { $("#detail_div").html(html); }
			});

		}',
		'columns' => array(
			array(
				'name' => 'cn_ordinal',
				'header' => 'Receive #',
				'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($receiveHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
							'<div style="display: inline-block"> &nbsp; /' . ReceiveHeader::CN_CONSTANT_ITEM . '/ &nbsp; </div>' .
							'<div style="display: inline-block">' . CHtml::activeDropDownList($receiveHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
							'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
							'<div style="display: inline-block">' . CHtml::activeTextField($receiveHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
				'value' => '$data->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM)',
				'htmlOptions' => array('style' => 'width: 200px'),
			),
			array(
				'header' => 'Tanggal',
				'name' => 'date',
				'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
			),
		),
	));
	?>
<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>