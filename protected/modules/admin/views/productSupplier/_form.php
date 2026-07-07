<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'product-supplier-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>



	<div class="row">
		<?php echo CHtml::label('Product', ''); ?>
		<?php echo CHtml::activeTextField($model,'product_id', 
			array(
				'readonly'=>true, 
				'onclick'=>'$("#product-dialog").dialog("open"); return false;',
				'onkeypress'=>'if (event.keyCode == 13) { $("#product-dialog").dialog("open"); return false; }'
			)); ?>
		<?php echo CHtml::error($model,'product_id'); ?>

		<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
			'id'=>'product-dialog',
			// additional javascript options for the dialog plugin
			'options'=>array(
				'title'=>'Product',
				'autoOpen'=>false,
				'width'=>'auto',
				'modal'=>true,
			),
		)); ?>
		<?php $this->widget('zii.widgets.grid.CGridView', array(
			'id'=>'product-grid',
			'dataProvider'=>$product->search(),
			'filter'=>$product,
			'selectionChanged'=>'js:function(id) {
				$("#'.CHtml::activeId($model, 'product_id').'").val($.fn.yiiGridView.getSelection(id));
				$("#product-dialog").dialog("close");
				if ($.fn.yiiGridView.getSelection(id) == "")
				{
					$("#product_name").html("");
					$("#product_description").html("");

				}
				else
				{
					$.ajax({
						type: "POST",
						dataType: "JSON",
						url: "'.CController::createUrl('ajaxJsonProduct').'",
						data: $("form").serialize(),
						success: function(data) {
							$("#product_name").html(data.product_name);
							$("#product_description").html(data.product_description);


						},
					});
				}
			}',
			'columns' => array(
				'name',
				'description',
			),
		));?>
		<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Nama', ''); ?>
		<?php echo CHtml::openTag('span', array('id' => 'product_name')); ?>
		<?php echo CHtml::encode(CHtml::value($model, 'product.name')); ?>
		<?php echo CHtml::closeTag('span'); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Deskripsi', ''); ?>
		<?php echo CHtml::openTag('span', array('id' => 'product_description')); ?>
		<?php echo CHtml::encode(CHtml::value($model, 'product.description')); ?>
		<?php echo CHtml::closeTag('span'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'unit_price'); ?>
		<?php echo $form->textField($model, 'unit_price'); ?>
		<?php echo $form->error($model, 'unit_price'); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Supplier', ''); ?>
		<?php echo CHtml::activeTextField($model,'supplier_id', 
			array(
				'readonly'=>true, 
				'onclick'=>'$("#supplier-dialog").dialog("open"); return false;',
				'onkeypress'=>'if (event.keyCode == 13) { $("#supplier-dialog").dialog("open"); return false; }'
			)); ?>
		<?php echo CHtml::error($model,'supplier_id'); ?>

		<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
			'id'=>'supplier-dialog',
			// additional javascript options for the dialog plugin
			'options'=>array(
				'title'=>'Supplier',
				'autoOpen'=>false,
				'width'=>'auto',
				'modal'=>true,
			),
		)); ?>
		<?php $this->widget('zii.widgets.grid.CGridView', array(
			'id'=>'supplier-grid',
			'dataProvider'=>$supplier->searchSortedByCompany(),
			'filter'=>$supplier,
			'selectionChanged'=>'js:function(id) {
				$("#'.CHtml::activeId($model, 'supplier_id').'").val($.fn.yiiGridView.getSelection(id));
				$("#supplier-dialog").dialog("close");
				if ($.fn.yiiGridView.getSelection(id) == "")
				{
					$("#supplier_name").html("");
					$("#supplier_company").html("");
					$("#supplier_address").html("");

				}
				else
				{
					$.ajax({
						type: "POST",
						dataType: "JSON",
						url: "'.CController::createUrl('ajaxJsonSupplier').'",
						data: $("form").serialize(),
						success: function(data) {
							$("#supplier_name").html(data.supplier_name);
							$("#supplier_company").html(data.supplier_company);
							$("#supplier_address").html(data.supplier_address);

						},
					});
				}
			}',
			'columns' => array(
				'name',
				'company',
				'address',
			),
		));?>
		<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Nama', ''); ?>
		<?php echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
		<?php echo CHtml::encode(CHtml::value($model, 'supplier.name')); ?>
		<?php echo CHtml::closeTag('span'); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Perusahaan', ''); ?>
		<?php echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
		<?php echo CHtml::encode(CHtml::value($model, 'supplier.company')); ?>
		<?php echo CHtml::closeTag('span'); ?>
	</div>

	<div class="row">
		<?php echo CHtml::label('Alamat', ''); ?>
		<?php echo CHtml::openTag('span', array('id' => 'supplier_address')); ?>
		<?php echo CHtml::encode(CHtml::value($model, 'supplier.address')); ?>
		<?php echo CHtml::closeTag('span'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'is_inactive'); ?>
		<?php echo $form->dropDownList($model, 'is_inactive', array('0' => 'Active', '1' => 'Inactive')); ?>
		<?php echo $form->error($model, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->