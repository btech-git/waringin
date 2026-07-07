<?php
$this->breadcrumbs = array(
	'Product Categories'=>array('create'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create ProductCategory', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('product-category-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Product Categories</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'product-category-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$model,
	'columns'=>array(
		'name',
		'unit.name: Satuan',
//		array(
//			'header' => 'Parent Category',
//			'filter' => CHtml::activeDropDownList($model, 'product_category_id',
//				CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'),
//				array(
//					'empty' => ''
//				)),
//			'value' => 'CHtml::encode(CHtml::value($data, "productCategory.name"))'
//		),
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
		),
	),
)); ?>
