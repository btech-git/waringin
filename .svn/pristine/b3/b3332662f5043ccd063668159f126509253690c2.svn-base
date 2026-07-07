<h1>Kelola Data Tanda Terima Penjualan</h1>
<div id="link">
    <?php echo CHtml::link('Create', array('create'), array('target' => '_blank')); ?>
</div>
<br />

<?php if (Yii::app()->user->hasFlash('message')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('message'); ?>
    </div>
<?php endif; ?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'payment-grid',
    'dataProvider' => $dataProvider,
    'filter' => $saleReceipt,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Tanda Terima Penjualan #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleReceipt, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . SaleReceiptHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($saleReceipt, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($saleReceipt, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter'=> false,
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($data, "date")))'
        ),
        array(
            'header' => 'Jatuh Tempo',
            'name' => 'due_date',
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($data, "due_date")))'
        ),
        array(
            'header' => 'Customer',
            'name' => 'customerId',
            'filter' => CHtml::activeDropDownList($saleReceipt, 'customer_id', CHtml::listData(Customer::model()->findAll(), 'id', 'company'), array('empty' => '')),
            'value' => 'CHtml::encode(CHtml::value($data, "customer.name"))',
        ),
        array(
            'header' => 'Amount',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "totalDetail")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
//		array(
//			'name'=>'is_inactive',
//			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
//			'value'=>'CHtml::encode(CHtml::value($data, "status"))',
//		),
        array(
            'class' => 'CButtonColumn',
            'template' => '{view}{update}{delete}',
            'afterDelete' => 'function(){ location.reload(); }'
        ),
    ),
));
?>
