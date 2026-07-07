<?php
$this->breadcrumbs = array(
	'Suppliers'=>array('create'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create Supplier', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('supplier-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Suppliers Barang</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'supplier-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$model,
	'columns'=>array(
		'name',
		'company',
		'address',
		'city',
		'province',
		array(
			'name'=>'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
			'value'=>'$data->status',
		),
		/*
		'phone',
		'fax',
		'email',
		'bank_account',
		'invoice_due_days',
		'note',
		'available_credit',
		'credit_limit',
		'discount_default',
		array(
            'filter' => CHtml::activeDropDownList($model, 'is_inactive', 
				array(
					'empty' => '',
					ActiveRecord::ACTIVE=> ActiveRecord::ACTIVE_LITERAL,
					ActiveRecord::INACTIVE=>  ActiveRecord::INACTIVE_LITERAL
				)),
            'value'=>'$data->status',
        ),
		*/
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
