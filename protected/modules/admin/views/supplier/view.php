<?php
$this->breadcrumbs = array(
	'Suppliers'=>array('admin'),
	$model->name,
);

$this->menu = array(
//	array('label'=>'List Supplier', 'url'=>array('index')),
	array('label'=>'Create Supplier', 'url'=>array('create')),
	array('label'=>'Update Supplier', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage Supplier', 'url'=>array('admin', 'type' => Yii::app()->session['type'])),
//	array('label'=>'Manage Product & Supplier', 'url'=>array('productSupplier/admin')),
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

<h1>View Supplier #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'name',
		'company',
		'address',
		'city',
		'province',
		'phone',
		'fax',
		'email',
		'bank_account',
		'bank_name',
		'branch',
		'invoice_due_days',
		'note',
		array(
			'label' => 'Available Credit',
			'value' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
				CHtml::value($model, 'available_credit'))),
		),
		array(
			'label' => 'Credit Limit',
			'value' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
				CHtml::value($model, 'credit_limit'))),
		),
		array(
			'label' => 'Discount Default',
			'value' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
				CHtml::value($model, 'discount_default'))),
		),
		array(
			'label' => 'Fee Delivery',
			'value' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
				CHtml::value($model, 'fee_delivery'))),
		),
		array(
			'label'=>'Status',
			'value'=>$model->status,
		),
	),
)); ?>
<br />
<?php if (count($model->productSuppliers) > 0) : ?>
<h2>Products Supplied</h2>
<table>
	<tr>
		<th>Product</th>
		<th>Category</th>
		<th>Price</th>
	</tr>
	
	<?php foreach ($model->productSuppliers as $productSupplier): ?>
		<tr>
			<td><?php echo CHtml::encode(CHtml::value($productSupplier, 'product.name')); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($productSupplier, 'product.productCategory.name')); ?></td>
			<td style="text-align: right">
				<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00',
				CHtml::value($productSupplier, 'unit_price'))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
</table>
<?php endif; ?>