<script type="text/javascript">
	function check() {
		
		<?php foreach ($products as $product): ?>
				document.getElementById("product_<?php echo CHtml::encode(CHtml::value($product, 'id')); ?>").checked = true;
		<?php endforeach; ?>

	}	
	
	function uncheck() {
		
		<?php foreach ($products as $product): ?>
				document.getElementById("product_<?php echo CHtml::encode(CHtml::value($product, 'id')); ?>").checked = false;
		<?php endforeach; ?>

	}	
	
        function tasker()
	 {
			<?php foreach ($products as $product): ?>
				<?php foreach ($billOfMaterials as $billOfMaterial): ?>
					<?php if($product->id == $billOfMaterial->product_id): ?>
						document.getElementById("product_<?php echo CHtml::encode(CHtml::value($product, 'id')); ?>").checked = true;
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endforeach; ?>
	 }	
		
	
	window.onload = tasker;
</script>

<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'item-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model->item); ?>

	<div class="row">
		<?php echo $form->labelEx($model->item, 'code'); ?>
		<?php echo $form->textField($model->item, 'code', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model->item, 'code'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model->item, 'name'); ?>
		<?php echo $form->textField($model->item, 'name', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model->item, 'name'); ?>
	</div>
        
        <div class="row">
                <?php echo $form->labelEx($model->item, 'weight_standard'); ?>
                <?php echo $form->textField($model->item, 'weight_standard', array('size'=>5, 'maxlength'=>10)); ?>  				
		<?php echo $form->error($model->item, 'weight_standard'); ?>
        </div>

	<div class="row">
		<?php echo $form->labelEx($model->item, 'description'); ?>
		<?php echo $form->textArea($model->item, 'description', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model->item, 'description'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model->item, 'item_category_id'); ?>
		<?php echo $form->dropDownList($model->item, 'item_category_id',
			CHtml::listData(ItemCategory::model()->findAll(), 'id', 'name'),
			array(
				'empty' => '-Select Category-'
			)); ?>
		<?php echo $form->error($model->item, 'item_category_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model->item, 'unit_id'); ?>
		<?php echo $form->dropDownList($model->item, 'unit_id',
			CHtml::listData(Unit::model()->findAll(), 'id', 'name'),
			array(
				'empty' => '-Select Unit-'
			)); ?>
		<?php echo $form->error($model->item, 'unit_id'); ?>
	</div>
        
        <div class="row">
		<?php echo CHtml::label('Select Product :', false); ?>
		<?php echo CHtml::button("Select All",array('title'=>"Select All",'onclick'=>'check()')); ?>
		<?php echo CHtml::button("Unselect All",array('title'=>"Unselect All",'onclick'=>'uncheck()')); ?>
		<table style="border:1px solid black;">
			<th></th>
			<th>Product</th>
			<th>Category</th>
			
			
			<?php $lastId = ''; ?>
			<?php foreach ($products as $product): ?>
			<?php $productCategoryId = CHtml::value($product, 'product_category_id_top'); ?>
				
			<?php if ($lastId !== $productCategoryId && $lastId !== ''): ?>
				<tr>
					<td colspan="4" style="border-top: thin solid ; background-color: azure;"></td>
				</tr>
			<?php endif; ?>
			<tr>
				<td><?php echo CHtml::checkbox('product_'.$product->id,false,array(
						'value'=>1, 'uncheckValue'=>0,
						'id'=>'product_'.$product->id,

					)); ?></td>
				<td><?php echo CHtml::label($product->name, false, array('style' => 'display: inline')); ?></td>
				<td><?php echo CHtml::encode(CHtml::value($product, 'productCategoryIdTop.name')); ?></td>
				
			</tr>
			
			<?php if ($lastId != $productCategoryId || $lastId == '' ): ?>
				<?php $lastId = $productCategoryId; ?>
			<?php endif; ?>
		<?php endforeach; ?>
		</table>
				
	</div>
        

	<div class="row">
		<?php echo $form->labelEx($model->item, 'is_inactive'); ?>
		<?php echo $form->dropDownList($model->item, 'is_inactive', array(
			ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL,
			ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL,
		)); ?>
		<?php echo $form->error($model->item, 'is_inactive'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->item->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->

