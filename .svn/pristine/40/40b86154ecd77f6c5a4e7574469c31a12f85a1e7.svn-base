<?php
$this->breadcrumbs=array(
	'Receive'=>array('/transaction/receive/create'),
	'View',
);?>

<h1>Bukti Penerimaan Barang Jadi</h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$productionReceive,
	'attributes'=>array(
		array(
			'label'=>'Penerimaan Barang Jadi #',
			'value'=>$productionReceive->getCodeNumber(ProductionReceiveHeader::CN_CONSTANT),
		),
		array(
			'label'=>'Tanggal',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy",$productionReceive->date),
		),
                array(
			'label'=>'Tanggal Produksi',
			'value'=>Yii::app()->dateFormatter->format("d MMMM yyyy",$productionReceive->date_production),
		),
		array(
			'label'=>'Bon Permintaan Bahan Baku #',
			'value'=>$productionReceive->productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT),
		),
		array(
			'label'=>'Employee',
			'value'=>$productionReceive->employee->name,
		),
		array(
			'label'=>'Catatan',
			'value'=>$productionReceive->note,
		),
	),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'purchase-detail-grid',
	'dataProvider'=>$detailsDataProvider,
	'columns'=>array(
		'item.name: Nama Barang',
		'item.unit.name: Satuan',
		array(
			'header'=>'Jumlah Terima',
			'value'=>'number_format($data->quantity, 2)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		array(
			'header'=>'Berat Terima',
			'value'=>'number_format($data->weight, 2)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		'memo: Catatan',
	),
)); ?>

<table>
	<tr style="background-color: skyblue">
        <td style="text-align:right; width: 35%">
			Total
        </td>
        <td style="text-align: right; width: 28%">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
				CHtml::encode(CHtml::value($productionReceive, 'totalQuantity')))); ?>
        </td>
		<td style="text-align: right;width: 20%">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
				CHtml::encode(CHtml::value($productionReceive, 'totalWeight')))); ?>
        </td>
		<td style="text-align: right;width: 17%">
			
		</td>
    </tr>
	

</table>

<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Manage', array('admin')); ?>
	<?php echo CHtml::link('Print', array('memo', 'id' =>$productionReceive->id )); ?>
</div>
