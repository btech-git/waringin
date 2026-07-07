<div class="form">

    <?php echo CHtml::beginForm(); ?>

    <div class="container">
        <div class="span-12">
            <div>
                <?php echo CHtml::errorSummary($saleReceipt->header); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanda Terima Penjualan #', false); ?>
                <?php echo CHtml::encode($saleReceipt->header->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleReceipt->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                ));
                ?>
                <?php echo CHtml::error($saleReceipt->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Jatuh Tempo', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleReceipt->header,
                    'attribute' => 'due_date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                ));
                ?>
                <?php echo CHtml::error($saleReceipt->header, 'due_date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($saleReceipt->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($saleReceipt->header, 'note'); ?>
            </div>
        </div>

        <?php if ($saleReceipt->header->isNewRecord): ?>
            <div class="span-12 last">
                <div class="row">
                    <?php echo CHtml::label('Customer', ''); ?>
                    <?php echo CHtml::activeTextField($saleReceipt->header, 'customer_id', array('readonly' => true, 'onclick' => '$("#customer-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#customer-dialog").dialog("open"); return false; }')); ?>
                    <?php echo CHtml::error($saleReceipt->header, 'customer_id'); ?>

                    <?php
                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                        'id' => 'customer-dialog',
                        // additional javascript options for the dialog plugin
                        'options' => array(
                            'title' => 'Customer',
                            'autoOpen' => false,
                            'width' => 'auto',
                            'modal' => true,
                        ),
                    ));
                    ?>
                    <?php
                    $this->widget('zii.widgets.grid.CGridView', array(
                        'id' => 'customer-grid',
                        'dataProvider' => $customerDataProvider,
                        'filter' => $customer,
                        'selectionChanged' => 'js:function(id) {
							$("#' . CHtml::activeId($saleReceipt->header, 'customer_id') . '").val($.fn.yiiGridView.getSelection(id));
							$("#customer-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#customer_id").html("");
								$("#customer_name").html("");
								$("#customer_company").html("");
								$("#customer_address").html("");
								$("#customer_city").html("");
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('ajaxJsonCustomer', array('id' => $saleReceipt->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#customer_id").html(data.customer_id);
										$("#customer_name").html(data.customer_name);
										$("#customer_company").html(data.customer_company);
										$("#customer_address").html(data.customer_address);
										$("#customer_city").html(data.customer_city);
									},
								});
							}
							$.ajax({
								type: "POST",
								url: "' . CController::createUrl('ajaxHtmlResetDetail', array('id' => $saleReceipt->header->id)) . '",
								data: $("form").serialize(),
								success: function(html) { $("#detail_div").html(html); },
							});
							$.fn.yiiGridView.update("sale-invoice-grid", {
								data: $("form").serialize()
							});
						}',
                        'columns' => array(
                            'name',
                            'company',
                            'address',
                        ),
                    ));
                    ?>
                    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
                </div>
            <?php endif; ?>


            <div class="row">
                <?php echo CHtml::label('Nama', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
                <?php echo CHtml::encode(CHtml::value($saleReceipt->header, 'customer.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($saleReceipt->header, 'customer.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Alamat', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_address')); ?>
                <?php echo CHtml::encode(CHtml::value($saleReceipt->header, 'customer.address')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>
        </div>
    </div>

    <hr />

    <?php if ($saleReceipt->header->isNewRecord): ?>
        <div class="row">
            <?php echo CHtml::button('Tambah Sale Invoice', array('name' => 'Search', 'onclick' => '$("#sale-invoice-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#sale-invoice-dialog").dialog("open"); return false; }')); ?>
            <?php echo CHtml::hiddenField('SaleInvoiceId'); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php echo CHtml::error($saleReceipt->header, 'error'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('saleReceipt' => $saleReceipt)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<div>
    <?php
    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
        'id' => 'sale-invoice-dialog',
        // additional javascript options for the dialog plugin
        'options' => array(
            'title' => 'Sale Invoice',
            'autoOpen' => false,
            'width' => 'auto',
            'modal' => true,
        ),
    ));
    ?>

    <?php
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'sale-invoice-grid',
        'dataProvider' => $saleInvoiceDataProvider,
        'filter' => $saleInvoice,
        'selectionChanged' => 'js:function(id) {
			$("#SaleInvoiceId").val($.fn.yiiGridView.getSelection(id));
			$("#sale-invoice-dialog").dialog("close");
			$.ajax({
				type: "POST",
				url: "' . CController::createUrl('ajaxHtmlAddSaleInvoice', array('id' => $saleReceipt->header->id)) . '",
				data: $("form").serialize(),
				success: function(html) { 
					$("#detail_div").html(html); 
				},
			});
		}',
        'columns' => array(
            array(
                'name' => 'cn_ordinal',
                'header' => 'Faktur Penjualan #',
                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleInvoice, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                '<div style="display: inline-block"> &nbsp; /' . SaleInvoice::CN_CONSTANT . '/ &nbsp; </div>' .
                '<div style="display: inline-block">' . CHtml::activeDropDownList($saleInvoice, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                '<div style="display: inline-block">' . CHtml::activeTextField($saleInvoice, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                'value' => '$data->getCodeNumber(SaleInvoice::CN_CONSTANT)',
                'htmlOptions' => array('style' => 'width: 200px'),
            ),
            array(
                'header' => 'Tanggal',
                'name' => 'date',
                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
            ),
            array(
                'header' => 'Customer',
                'filter' => CHtml::listData(Customer::model()->findAll(), 'id', 'name'),
                'value' => 'CHtml::value($data, "deliveryHeader.saleHeader.customer.company")',
            ),
            array(
                'header' => 'Total',
                'filter' => false,
                'value' => 'number_format($data->totalSale, 2)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
        ),
    ));
    ?>

    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
</div>
