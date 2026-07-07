<?php
$this->breadcrumbs = array(
	'Items'=>array('index'),
	$model->name,
);

$this->menu = array(
	array('label'=>'List Item', 'url'=>array('index')),
	array('label'=>'Create Item', 'url'=>array('create')),
	array('label'=>'Update Item', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Item', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Item', 'url'=>array('admin')),
);
?>

<style>
	table {
		border-top: 1px solid; 
		border-left: 1px solid;
	}
	
	th, td {
		border-right: 1px solid; border-bottom: 1px solid;
	}
</style>

<h1>View Item #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'code',
		'name',
                array(
                        'label'=>'Berat Standard',
                        'value'=>$model->weight_standard,
                ),
		'description',
		array(
			'label'=>'Category',
			'value'=>$model->itemCategory->name,
		),
		array(
			'label'=>'Satuan',
			'value'=>$model->unit->name,
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>

<?php if (count($model->billOfMaterials) > 0) : ?>
<h2>Material</h2>
<table>
	<tr>
		<th>Product</th>
		<th>Category</th>
	</tr>
	
	<?php foreach ($model->billOfMaterials as $material): ?>
		<tr>
			<td><?php echo CHtml::encode(CHtml::value($material, 'product.name')); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($material, 'product.productCategoryIdTop.name')); ?></td>
		</tr>
	<?php endforeach; ?>
</table>
<?php endif; ?>
