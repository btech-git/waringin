<?php
$this->breadcrumbs = array(
	'Items'=>array('admin'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create Item', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('item-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Items</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search', '#', array('class'=>'search-button')); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', array(
	'model'=>$model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'item-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'code',
		'name',
		'description',
		array(
			'header' => 'Category',
			'filter' => CHtml::activeDropDownList($model, 'item_category_id',
				CHtml::listData(ItemCategory::model()->findAll(), 'id', 'name'),
				array(
					'empty' => ''
				)),
			'value' => 'CHtml::encode(CHtml::value($data, "itemCategory.name"))'
		),
		array(
			'header' => 'Satuan',
			'filter' => CHtml::activeDropDownList($model, 'unit_id',
				CHtml::listData(Unit::model()->findAll(), 'id', 'name'),
				array(
					'empty' => ''
				)),
			'value' => 'CHtml::encode(CHtml::value($data, "unit.name"))'
		),
		/*
		'is_inactive',
		*/
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
