<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'customer-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'code'); ?>
		<?php echo $form->textField($model, 'code', array('size'=>20, 'maxlength'=>20)); ?>
		<?php echo $form->error($model, 'code'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'name'); ?>
		<?php echo $form->textField($model, 'name', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'company'); ?>
		<?php echo $form->textField($model, 'company', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'company'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'address'); ?>
		<?php echo $form->textArea($model, 'address', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'address'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'city'); ?>
		<?php echo $form->textField($model, 'city', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'city'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'province'); ?>
		<?php echo $form->textField($model, 'province', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'province'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'phone'); ?>
		<?php echo $form->textField($model, 'phone', array('size'=>20, 'maxlength'=>20)); ?>
		<?php echo $form->error($model, 'phone'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'fax'); ?>
		<?php echo $form->textField($model, 'fax', array('size'=>20, 'maxlength'=>20)); ?>
		<?php echo $form->error($model, 'fax'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'email'); ?>
		<?php echo $form->textField($model, 'email', array('size'=>20, 'maxlength'=>20)); ?>
		<?php echo $form->error($model, 'email'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'bank_name'); ?>
		<?php echo $form->textField($model, 'bank_name', array('size'=>20, 'maxlength'=>20)); ?>
		<?php echo $form->error($model, 'bank_name'); ?>
	</div>
	
	<div class="row">
		<?php echo $form->labelEx($model, 'branch'); ?>
		<?php echo $form->textField($model, 'branch', array('size'=>20, 'maxlength'=>20)); ?>
		<?php echo $form->error($model, 'branch'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'note'); ?>
		<?php echo $form->textArea($model, 'note', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'note'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'invoice_due_days'); ?>
		<?php echo $form->textField($model, 'invoice_due_days'); ?>
		<?php echo $form->error($model, 'invoice_due_days'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'available_credit'); ?>
		<?php echo $form->textField($model, 'available_credit', array('size'=>18, 'maxlength'=>18)); ?>
		<?php echo $form->error($model, 'available_credit'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'credit_limit'); ?>
		<?php echo $form->textField($model, 'credit_limit', array('size'=>18, 'maxlength'=>18)); ?>
		<?php echo $form->error($model, 'credit_limit'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'discount_default'); ?>
		<?php echo $form->textField($model, 'discount_default', array('size'=>10, 'maxlength'=>10)); ?>
		<?php echo $form->error($model, 'discount_default'); ?>
	</div>
	
	<?php if (!$model->isNewRecord): ?>
		<div class="row">
			<?php echo $form->labelEx($model, 'is_inactive'); ?>
			<?php echo $form->dropDownList($model, 'is_inactive', array(
				ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL,
				ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL,
			)); ?>
			<?php echo $form->error($model, 'is_inactive'); ?>
		</div>
	<?php endif; ?>

	

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->
