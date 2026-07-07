<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
    "http://www.w3.org/TR/html4/loose.dtd">
<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Faktur Penjualan#', false); ?>
                <?php echo CHtml::encode($saleInvoice->header->getCodeNumber(SaleInvoice::CN_CONSTANT)); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleInvoice->header,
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
                <?php echo CHtml::error($saleInvoice->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($saleInvoice->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($saleInvoice->header, 'note'); ?>
            </div>

        </div>
        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::hiddenField('CustomerCompanyName'); ?>
                <?php echo CHtml::label('Delivery #', ''); ?>
                <?php if ($saleInvoice->header->isNewRecord): ?>
                    <?php echo CHtml::activeTextField($saleInvoice->header, 'delivery_header_id', array('readonly' => true, 'onclick' => '$("#delivery-header-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#delivery-header-dialog").dialog("open"); return false; }')); ?>
                    <?php echo CHtml::openTag('span', array('id' => 'delivery_header_codeNumber')); ?>
                    <?php echo CHtml::encode(($saleInvoice->header->deliveryHeader === null) ? '' : $saleInvoice->header->deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT)); ?>
                    <?php echo CHtml::closeTag('span'); ?>
                    <?php echo CHtml::error($saleInvoice->header, 'delivery_header_id'); ?>

                    <?php
                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                        'id' => 'delivery-header-dialog',
                        // additional javascript options for the dialog plugin
                        'options' => array(
                            'title' => 'Delivery',
                            'autoOpen' => false,
                            'width' => 'auto',
                            'modal' => true,
                        ),
                    ));
                    ?>
                    <?php
                    $this->widget('zii.widgets.grid.CGridView', array(
                        'id' => 'delivery-header-grid',
                        'dataProvider' => $deliveryHeaderDataProvider,
                        'filter' => $deliveryHeader,
                        'selectionChanged' => 'js:function(id) {
							$("#' . CHtml::activeId($saleInvoice->header, 'delivery_header_id') . '").val($.fn.yiiGridView.getSelection(id));
							$("#delivery-header-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#delivery_header_codeNumber").html("");
								$("#customer_company").html("");
								$("#delivery_header_date").html("");
								$("#' . CHtml::activeId($saleInvoice->header, 'due_date') . '").val("");
								$("#due_date_formatted").html("");
								$("#customer_top").html("");
								$("#CustomerCompanyName").val("");	//hidden field
								
								//refresh sale return
								//function is placed here because we need to refresh after CustomerCompanyName value has been updated
								$.fn.yiiGridView.update("sale-return-header-grid", {
									data: $("#CustomerCompanyName").serialize()
								});
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('AjaxJsonDelivery', array('id' => $saleInvoice->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#delivery_header_codeNumber").html(data.delivery_header_codeNumber);
										$("#customer_company").html(data.customer_company);
										$("#delivery_header_date").html(data.delivery_header_date);
										$("#' . CHtml::activeId($saleInvoice->header, 'due_date') . '").val(data.due_date_raw);
//										$("#due_date_formatted").html(data.due_date_formatted);
										$("#customer_top").html(data.customer_top);
										$("#CustomerCompanyName").val(data.customer_company);	//hidden field
										
										//refresh sale return
										//function is placed here because we need to refresh after CustomerCompanyName value has been updated
										$.fn.yiiGridView.update("sale-return-header-grid", {
											data: $("#CustomerCompanyName").serialize()
										});
									},
								});
							}
							$.ajax({
								type: "POST",
								url: "' . CController::createUrl('ajaxHtmlShowDelivery', array('id' => $saleInvoice->header->id)) . '",
								data: $("form").serialize(),
								success: function(html) { $("#detail_div").html(html); },
							});
						}',
                        'columns' => array(
                            array(
                                'name' => 'cn_ordinal',
                                'header' => 'Delivery #',
                                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($deliveryHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                                '<div style="display: inline-block"> &nbsp; // &nbsp; </div>' .
                                '<div style="display: inline-block">' . CHtml::activeDropDownList($deliveryHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
                                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                                '<div style="display: inline-block">' . CHtml::activeTextField($deliveryHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                                'value' => '$data->getCodeNumber($data::CN_CONSTANT)',
                                'htmlOptions' => array('style' => 'width: 200px'),
                            ),
                            array(
                                'header' => 'Tanggal',
                                'name' => 'date',
                                'filter' => false,
                                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
                            ),
                            array(
                                'header' => 'Sale Order #',
                                'name' => 'saleOrderId',
                                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($deliveryHeader, 'saleHeaderCnOrdinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                                '<div style="display: inline-block"> &nbsp; /' . $deliveryHeader::CN_CONSTANT . '/ &nbsp; </div>' .
                                '<div style="display: inline-block">' . CHtml::activeDropDownList($deliveryHeader, 'saleHeaderCnMonth', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
                                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                                '<div style="display: inline-block">' . CHtml::activeTextField($deliveryHeader, 'saleHeaderCnYear', array('maxLength' => 2, 'size' => 2)) . '</div>',
                                'value' => '$data->saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT)'
                            ),
                            array(
                                'name' => 'customerId',
                                'header' => 'Customer',
                                'filter' => CHtml::dropDownList('CustomerId', $customerId, CHtml::listData(Customer::model()->findAll(array('order' => 'company')), 'id', 'company'), array('empty' => '')),
//								'filter' => CHtml::textField('CustomerCompany', $customerCompany, array('maxLength' => 60, 'size' => 10)),
                                'value' => 'CHtml::value($data, "saleHeader.customer.company")',
                            ),
                        ),
                    ));
                    ?>
                    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
                <?php else: ?>
                    <?php echo isset($saleInvoice->header->delivery_header_id) ? CHtml::encode($saleInvoice->header->deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT)) : ''; ?>
                <?php endif; ?>
            </div>
            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($saleInvoice->header, 'deliveryHeader.saleHeader.customer.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Jatuh Tempo', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleInvoice->header,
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
            </div>
        </div>

        <div class="row">
            <?php echo CHtml::error($saleInvoice->header, 'error'); ?>
        </div>

        <hr />

        <div id="detail_div">
            <?php $this->renderPartial('_detail', array('saleInvoice' => $saleInvoice, 'delivery' => ($saleInvoice->header->deliveryHeader === null) ? DeliveryHeader::model() : $saleInvoice->header->deliveryHeader)); ?>
        </div>

        <div class="row buttons">
            <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
        </div>

        <?php echo CHtml::endForm(); ?>

    </div><!-- form -->