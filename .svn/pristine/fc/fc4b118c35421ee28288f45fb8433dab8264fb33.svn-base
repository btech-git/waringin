<h1>Kelola Data Supplier Invoice</h1>
<div id="link">
    <?php echo CHtml::link('Create', array('create'), array('target'=>'_blank')); ?>
</div>
<br />

<?php if(Yii::app()->user->hasFlash('message')): ?>
	<div class="flash-success">
		<?php echo Yii::app()->user->getFlash('message'); ?>
	</div>
<?php endif; ?>

<center>
	<?php echo CHtml::beginForm(array( '' ), 'get'); ?>
	<div class="row">
		Tanggal Mulai
		<?php
		$this->widget('zii.widgets.jui.CJuiDatePicker', array(
			'name' => 'StartDate',
			'options' => array(
				'dateFormat' => 'yy-mm-dd',
			),
			'htmlOptions' => array(
				'readonly' => true,
			),
		));
		?>

		Sampai
		<?php
		$this->widget('zii.widgets.jui.CJuiDatePicker', array(
			'name' => 'EndDate',
			'options' => array(
				'dateFormat' => 'yy-mm-dd',
			),
			'htmlOptions' => array(
				'readonly' => true,
			),
		));
		?>
	</div>

	<div class="row button">
		<?php echo CHtml::submitButton('Show', array( 'onclick' => '$("#CurrentSort").val(""); return true;', 'name' => 'Submit' )); ?>
		<?php echo CHtml::resetButton('Clear'); ?>
	</div>
	<?php echo CHtml::endForm(); ?>
</center>

<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id'=>'purchase-grid',
    'dataProvider'=>$dataProvider,
    'filter'=>$model,
    'columns'=>array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Pembelian #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . SupplierInvoice::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeDropDownList($model, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(SupplierInvoice::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
			'header' => 'Tanggal',
			'name' => 'date',
            'filter'=> false,
//			'filter'=>CHtml::activeTextField($model, 'date'),
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($data, "date")))',
			'htmlOptions' => array('style' => 'width: 120px'),
		),
		array(
			'header' => 'Supplier',
			'name' => 'supplierCompanyName',
			'filter' => CHtml::textField('SupplierCompany', $supplierCompany, array('maxLength' => 60, 'size' => 10)),
			'value' => 'CHtml::value($data, "purchaseInvoiceHeader.classifyHeader.receiveHeader.purchaseHeader.supplier.company")',
		),
		'note',
        array(
            'filter' => CHtml::activeDropDownList($model, 'is_inactive', 
				array(
					'empty' => '',
					ActiveRecord::ACTIVE=> ActiveRecord::ACTIVE_LITERAL,
					ActiveRecord::INACTIVE=>  ActiveRecord::INACTIVE_LITERAL
				)),
            'value'=>'$data->status',
        ),
		
        array(
            'class'=>'CButtonColumn',
			'template' => '{view}{update}{delete}',
            'updateButtonUrl'=>'CHtml::normalizeUrl(array("update", "id"=>$data->id))',
			'afterDelete' => 'function(){ location.reload(); }'
        ),
    ),
)); ?>
