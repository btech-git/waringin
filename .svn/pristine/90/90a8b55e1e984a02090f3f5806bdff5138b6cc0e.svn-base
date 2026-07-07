<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'header-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($supplier->header); ?>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'name'); ?>
		<?php echo $form->textField($supplier->header, 'name', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'company'); ?>
		<?php echo $form->textField($supplier->header, 'company', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'company'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'address'); ?>
		<?php echo $form->textArea($supplier->header, 'address', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($supplier->header, 'address'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'city'); ?>
		<?php echo $form->textField($supplier->header, 'city', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'city'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'province'); ?>
		<?php echo $form->textField($supplier->header, 'province', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'province'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'phone'); ?>
		<?php echo $form->textField($supplier->header, 'phone', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'phone'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'fax'); ?>
		<?php echo $form->textField($supplier->header, 'fax', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'fax'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'email'); ?>
		<?php echo $form->textField($supplier->header, 'email', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'email'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'bank_account'); ?>
		<?php echo $form->textField($supplier->header, 'bank_account', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'bank_account'); ?>
	</div>
	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'bank_name'); ?>
		<?php echo $form->textField($supplier->header, 'bank_name', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'bank_name'); ?>
	</div>
	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'branch'); ?>
		<?php echo $form->textField($supplier->header, 'branch', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($supplier->header, 'branch'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'invoice_due_days'); ?>
		<?php echo $form->textField($supplier->header, 'invoice_due_days'); ?>
		<?php echo $form->error($supplier->header, 'invoice_due_days'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'note'); ?>
		<?php echo $form->textArea($supplier->header, 'note', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($supplier->header, 'note'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'available_credit'); ?>
		<?php echo $form->textField($supplier->header, 'available_credit', array('size'=>18, 'maxlength'=>18)); ?>
		<?php echo $form->error($supplier->header, 'available_credit'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'credit_limit'); ?>
		<?php echo $form->textField($supplier->header, 'credit_limit', array('size'=>18, 'maxlength'=>18)); ?>
		<?php echo $form->error($supplier->header, 'credit_limit'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'discount_default'); ?>
		<?php echo $form->textField($supplier->header, 'discount_default', array('size'=>10, 'maxlength'=>10)); ?>
		<?php echo $form->error($supplier->header, 'discount_default'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($supplier->header, 'fee_delivery'); ?>
		<?php echo $form->textField($supplier->header, 'fee_delivery', array('size'=>18, 'maxlength'=>18)); ?>
		<?php echo $form->error($supplier->header, 'fee_delivery'); ?>
	</div>
	
	<?php if (!$supplier->header->isNewRecord): ?>
		<div class="row">
			<?php echo $form->labelEx($supplier->header, 'is_inactive'); ?>
			<?php echo $form->dropDownList($supplier->header, 'is_inactive', array('0' => 'Active', '1' => 'Inactive')); ?>
			<?php echo $form->error($supplier->header, 'is_inactive'); ?>
		</div>
	<?php endif; ?>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('supplier'=>$supplier,)); ?>
    </div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name'=>'Submit', 'confirm'=>'Are you sure you want to save?')); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->
