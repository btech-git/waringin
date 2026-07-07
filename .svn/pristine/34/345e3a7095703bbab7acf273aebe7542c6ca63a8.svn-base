<h1>Kelola Data Pembayaran Pembelian Barang</h1>

<?php if (Yii::app()->user->hasFlash('message')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('message'); ?>
    </div>
<?php endif; ?>

<div id="link">
    <?php echo CHtml::link('Pembayaran Bahan', array('admin')); ?>
</div>
<br />

<center>
    <?php echo CHtml::beginForm(array(''), 'get'); ?>
    <div class="row">
        Tanggal Mulai
        <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'name' => 'StartDate',
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
            ),
            'htmlOptions' => array(
                'readonly' => true,
            ),
        ));
        ?>

        Sampai
        <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'name' => 'EndDate',
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
            ),
            'htmlOptions' => array(
                'readonly' => true,
            ),
        ));
        ?>
    </div>

    <div class="row button">
        <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;', 'name' => 'Submit')); ?>
        <?php echo CHtml::resetButton('Clear'); ?>
    </div>
    <?php echo CHtml::endForm(); ?>
</center>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-grid',
    'dataProvider' => $dataProvider,
    'filter' => $model,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Invoice #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . PurchaseInvoiceHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($model, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 200px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
//			'filter'=>CHtml::activeTextField($model, 'date'),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($data, "date")))',
            'htmlOptions' => array('style' => 'width: 120px'),
        ),
//		'note',
        array(
            'header' => 'Jatuh Tempo',
            'name' => 'due_date',
//			'filter'=>CHtml::activeTextField($model, 'date'),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($data, "due_date")))',
            'htmlOptions' => array('style' => 'width: 120px'),
        ),
        array(
            'header' => 'Penerimaan #',
            'name' => 'receiveId',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'rcCnOrdinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; // &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($model, 'rcCnMonth', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($model, 'rcCnYear', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'type' => 'raw',
            'value' => '
				($data->receiveHeader->purchaseHeader->purchaseDetailItems != null) ?

				CHtml::link($data->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM),
				array("/transaction/receiveItem/view", "id" => $data->receiveHeader->id),
				array("target" => "_blank"))
				
				:
				CHtml::link($data->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT),
				array("/transaction/receive/view", "id" => $data->receiveHeader->id),
				array("target" => "_blank"))

				'
        ),
        array(
            'header' => 'Supplier',
            'name' => 'supplierCompanyName',
            'filter' => CHtml::textField('SupplierCompany', $supplierCompany, array('maxLength' => 60, 'size' => 10)),
            'value' => 'CHtml::value($data, "receiveHeader.purchaseHeader.supplier.name")',
        ),
        array(
            'header' => 'DP 1',
            'filter' => false, //CHtml::activeTextField($purchase, 'grandTotal'),
            'value' => 'Yii::app()->numberFormatter->format("#,##0", CHtml::encode(CHtml::value($data, "downpayment_1")))',
            'htmlOptions' => array(
                'style' => 'text-align: right'
            ),
        ),
        array(
            'header' => 'Grand Total',
            'filter' => false, //CHtml::activeTextField($purchase, 'grandTotal'),
            'value' => 'Yii::app()->numberFormatter->format("#,##0", CHtml::encode(CHtml::value($data, "grand_total")))',
            'htmlOptions' => array(
                'style' => 'text-align: right'
            ),
        ),
//        array(
//            'name'=>'is_inactive',
//            'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
//            'value'=>'CHtml::encode(CHtml::value($data, "status"))',
//        ),
        array(
            'header' => 'Status',
            'name' => 'is_paid',
            'filter' => CHtml::activeDropDownList($model, 'is_paid', array(
                PurchaseInvoiceHeader::PENDING => PurchaseInvoiceHeader::PENDING_LITERAL,
                PurchaseInvoiceHeader::PAID => PurchaseInvoiceHeader::PAID_LITERAL
                    ), array(
                'empty' => ''
            )),
            'type' => 'raw',
            'value' => '($data->is_paid == 0)
					? CHtml::link("Pay", array("purchasePayment/paymentItem", "id"=>$data->id), array("class" => "pay-button"))
					: "Paid"',
        ),
    ),
));
?>
