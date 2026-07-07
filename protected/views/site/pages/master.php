<?php
$this->pageTitle = Yii::app()->name . ' - Master';
$this->breadcrumbs = array(
    'Waringin',
);
?>
<h1>Halaman Master</h1>

<div class="form">
    <fieldset>
        <legend>Data Bahan</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%"><?php echo CHtml::link('Bahan', array('/admin/product/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Bahan Sampah', array('/admin/productWaste/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Kategori Bahan', array('/admin/productCategory/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Supplier Bahan', array('/admin/supplierProduct/admin')); ?></li>
            <br class="clear" />
        </ul>
    </fieldset>
    <fieldset>
        <legend>Data Barang</legend>
        <ul style="display: table-cell; width: 800px">			
            <li style="width: 50%"><?php echo CHtml::link('Supplier Barang', array('/admin/supplier/admin')); ?></li>
            <br class="clear" />
        </ul>
    </fieldset>
    <fieldset>
        <legend>Data Barang Jadi</legend>
        <ul style="display: table-cell; width: 800px">			
            <li style="width: 50%"><?php echo CHtml::link('Barang Jadi', array('/admin/item/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Kategori Barang Jadi', array('/admin/itemCategory/admin')); ?></li>
            <br class="clear" />
        </ul>
    </fieldset>
    <fieldset>
        <legend>Data Master</legend>
        <ul style="display: table-cell; width: 800px">
            <li style="width: 50%"><?php echo CHtml::link('Unit', array('/admin/unit/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Customer', array('/admin/customer/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Employee', array('/admin/employee/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Account', array('/admin/account/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('AccountCategory', array('/admin/accountCategory/admin')); ?></li>
            <br class="clear" />
            <li style="width: 50%"><?php echo CHtml::link('Warehouse', array('/admin/warehouse/admin')); ?></li>
            <br class="clear" />
        </ul>
    </fieldset>
</div>