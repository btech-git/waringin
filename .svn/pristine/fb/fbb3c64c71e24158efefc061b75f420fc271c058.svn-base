<?php
$this->breadcrumbs = array(
	'Product Categories'=>array('admin'),
	$model->name,
);

$this->menu = array(
	array('label'=>'Create ProductCategory', 'url'=>array('create')),
	array('label'=>'Update ProductCategory', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage ProductCategory', 'url'=>array('admin')),
	array('label'=>'Update All Products Price', 
		'url' => '#',
		'linkOptions'=>array(
			'submit' => array('updatePrice', 'id' => $model->id), 
			'confirm'=>'Are you sure you want to update all Product\'s price?')),
);
?>

<?php if(Yii::app()->user->hasFlash('message')): ?>
	<div class="flash-success">
		<?php echo Yii::app()->user->getFlash('message'); ?>
	</div>
<?php endif; ?>

<h1>View Product Category #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'name',
//		array(
//			'label' => 'Parent Category',
//			'value' => CHtml::encode(CHtml::value($model, 'productCategory.name'))
//		),
		array(
			'label' => 'Unit',
			'value' => CHtml::encode(CHtml::value($model, 'unit.name'))
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
