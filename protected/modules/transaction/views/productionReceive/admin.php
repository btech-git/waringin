<h1>Kelola Bukti Penerimaan Barang Jadi</h1>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
</div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'receive-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$productionReceive,
	'columns'=>array(
		array(
			'name' => 'cn_ordinal',
			'header' => 'Penerimaan Produksi #',
			'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($productionReceive, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
						'<div style="display: inline-block"> &nbsp; /' . ProductionReceiveHeader::CN_CONSTANT . '/ &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeDropDownList($productionReceive, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
						'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
						'<div style="display: inline-block">' . CHtml::activeTextField($productionReceive, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
			'value' => '$data->getCodeNumber(ProductionReceiveHeader::CN_CONSTANT)',
			'htmlOptions' => array('style' => 'width: 300px'),
		),
		array(
			'header' => 'Tanggal',
			'name' => 'date_production',
            'filter'=> false,
			'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date_production)'
		),
		array(
			'header' => 'Employee',
			'filter' => CHtml::textField('EmployeeName', $employeeName),
			'value' => 'CHtml::encode(CHtml::value($data, "employee.name"))',
		),
		
		array(
			'name'=>'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
			'value'=>'$data->Status',
		),	
		array(
			'class'=>'CButtonColumn',
			'template'=>'{view}{update}{delete}',
		),
	),
)); ?>
