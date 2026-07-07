<?php
	$this->pageTitle = Yii::app()->name . ' - Production';
	$this->breadcrumbs = array(
		'Waringin',
	);
?>
<h1>Halaman Produksi</h1>

<div class="form">
    <fieldset>
		<legend>Produksi</legend>
		<ul style="display: table-cell; width: 800px">
			<li style="width: 50%"><?php echo CHtml::link('Press', array ('/transaction/press/create'));?></li>
			<br class="clear" />
			<li style="width: 50%"><?php echo CHtml::link('Bon Permintaan Bahan Produksi', array ('/transaction/productionRequest/create'));?></li>
			<br class="clear" />
			<li style="width: 50%"><?php echo CHtml::link('Bukti Pengiriman Bahan Produksi', array ('/transaction/productionMaterial/create'));?></li>
			<br class="clear" />
			<li style="width: 50%"><?php echo CHtml::link('Bukti Penerimaan Barang Jadi', array ('/transaction/productionReceive/create'));?></li>
			<br class="clear" />
			<li style="width: 50%"><?php echo CHtml::link('Penyesuaian Bahan Baku', array ('/transaction/adjustmentMaterial/create'));?></li>
			<br class="clear" />
			<li style="width: 50%"><?php echo CHtml::link('Penyesuaian Barang Jadi', array ('/transaction/adjustmentFinishedGoods/create'));?></li>
			<br class="clear" />
		</ul>
	</fieldset>
</div>
