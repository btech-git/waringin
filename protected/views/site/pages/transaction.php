<?php
$this->pageTitle = Yii::app()->name . ' - Transaction';
$this->breadcrumbs = array(
    'Waringin',
);
?>

<h1>Modul Transaksi</h1>

<div class="form">
    <fieldset>
        <legend>Transaksi Bahan</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%"><?php echo CHtml::link('Order Pembelian Bahan', array('/transaction/purchase/create')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Penerimaan Bahan', array('/transaction/receive/create')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Sortir', array('/transaction/classify/create')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Rincian Laporan Pembelian Bahan', array('/transaction/purchaseInvoice/create')); ?></li>
            <br class="clear" />
        </ul>
    </fieldset>
    <fieldset>
        <legend>Transaksi Barang</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%"><?php echo CHtml::link('Order Pembelian Barang', array('/transaction/purchaseItem/create')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Penerimaan Barang', array('/transaction/receive/createReceiveItem')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Rincian Laporan Pembelian Barang', array('/transaction/purchaseInvoiceItem/admin')); ?></li>
            <br class="clear" />
        </ul>
    </fieldset>

    <fieldset>
        <legend>Penjualan</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%"><?php echo CHtml::link('Order Penjualan', array('/transaction/sale/create')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Pengiriman', array('/transaction/delivery/create')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Retur Penjualan', array('/transaction/saleReturn/create')); ?></li>
            <br class="clear" />

        </ul>
    </fieldset>

</div>
