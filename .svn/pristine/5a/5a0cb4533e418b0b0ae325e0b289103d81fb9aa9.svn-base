<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Penjualan #', false); ?>
                <?php echo CHtml::encode($sale->header->getCodeNumber(SaleHeader::CN_CONSTANT)); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $sale->header,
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
                <?php echo CHtml::error($sale->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal PO', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $sale->header,
                    'attribute' => 'customer_order_date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                ));
                ?>
                <?php echo CHtml::error($sale->header, 'customer_order_date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Mata Uang', ''); ?>
                <?php echo CHtml::activeDropDownList($sale->header, 'currency_id', CHtml::listData(Currency::model()->findAll(), 'id', 'code'), array('empty' => '-- Pilih Mata Uang --')); ?>
                <?php echo CHtml::error($sale->header, 'currency_id'); ?>
            </div>
			
            <div class="row">
                <?php echo CHtml::label('Nilai Tukar', ''); ?>
                <?php echo CHtml::activeTextField($sale->header, 'exchange_rate'); ?>
                <?php echo CHtml::error($sale->header, 'exchange_rate'); ?>
            </div>
        </div>

        <div class="span-12 last">
			
            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php
                echo CHtml::activeTextField($sale->header, 'customer_id', array(
                    'readonly' => true,
                    'onclick' => '$("#customer-dialog").dialog("open"); return false;',
                    'onkeypress' => 'if (event.keyCode == 13) { $("#customer-dialog").dialog("open"); return false; }'
                ));
                ?>
                <?php echo CHtml::error($sale->header, 'customer_id'); ?>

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
                    'dataProvider' => $customer->search(),
                    'filter' => $customer,
                    'selectionChanged' => 'js:function(id) {
						$("#' . CHtml::activeId($sale->header, 'customer_id') . '").val($.fn.yiiGridView.getSelection(id));
						$("#customer-dialog").dialog("close");
						if ($.fn.yiiGridView.getSelection(id) == "")
						{
							$("#customer_name").html("");
							$("#customer_company").html("");
							$("#customer_address").html("");

						}
						else
						{
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonCustomer', array('id' => $sale->header->id)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#customer_name").html(data.customer_name);
									$("#customer_company").html(data.customer_company);
									$("#customer_address").html(data.customer_address);
									
								},
							});
						}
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

            <div class="row">
                <?php echo CHtml::label('Nama', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
                <?php echo CHtml::encode(CHtml::value($sale->header, 'customer.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($sale->header, 'customer.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <!--			<div class="row">
            <?php //echo CHtml::label('PPN / non-PPN', false); ?>
            <?php
            //echo CHtml::activeDropDownList($sale->header, 'is_tax', array(
//					'empty' => '-- PPN/Non-PPN --',
//					'1' => 'Tax',
//					'0' => 'Non-tax'),
//					array(
//					'onchange' => CHtml::ajax(array(
//						'type' => 'POST',
//						'dataType' => 'JSON',
//						'url' => CController::createUrl('ajaxJsonTotalBottom', array('id' => $sale->header->id)), //index is any number
//						'success' => 'function(data) {
//							$("#taxPercentage").html(data.taxPercentage);
//							$("#taxValue").html(data.taxValue);
//							$("#grand_total").html(data.grandTotal);
//						}',
//					)). 'hideShowTotalAndPpn();',
//				)); 
            ?>
                                    </div>-->

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($sale->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($sale->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />



    <div class="row">
        <?php echo CHtml::error($sale->header, 'error'); ?>
    </div>

    <div class="row">
        <?php
        echo CHtml::button('Cari Barang', array(
            'name' => 'Search',
            'onclick' => '$("#search-dialog").dialog("open"); return false;',
            'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }'
        ));
        ?>
        <?php echo CHtml::hiddenField('ItemId'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('sale' => $sale)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<?php
//product
$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => 'search-dialog',
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Product',
        'autoOpen' => false,
        'width' => 'auto',
        'modal' => true,
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'product-grid',
    'dataProvider' => $itemDataProvider,
    'filter' => $item,
    'selectionChanged' => 'js:function(id) {
		$("#ItemId").val($.fn.yiiGridView.getSelection(id));
		$("#search-dialog").dialog("close");
		$.ajax({
			type: "POST",
			url: "' . CController::createUrl('ajaxHtmlAddDetail', array('id' => $sale->header->id,)) . '",
			data: $("form").serialize(),
			success: function(html) { 
				$("#detail_div").html(html);
			},
		});
	}',
    'columns' => array(
        array(
            'header' => 'Item Name',
            'name' => 'name',
            'filter' => CHtml::activeTextField($item, 'name'),
            'value' => 'CHtml::value($data, "name")',
        ),
        'description',
        array(
            'header' => 'Category',
            'filter' => CHtml::activeDropDownList($item, 'item_category_id', CHtml::listData(ItemCategory::model()->findAll(array('order' => 'name')), 'id', 'name'), array('empty' => '')),
            'value' => 'CHtml::value($data, "itemCategory.name")',
        ),
        'unit.name: Satuan',
    ),
));
?>

<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
