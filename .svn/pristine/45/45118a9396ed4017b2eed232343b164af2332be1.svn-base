<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($productionReceive->header); ?>

    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Penerimaan Barang Jadi#', false); ?>
                <span id="receive_header_codeNumber">
                    <?php echo CHtml::encode($productionReceive->header->getCodeNumber(ProductionReceiveHeader::CN_CONSTANT)); ?>
                </span>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $productionReceive->header,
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
                <?php echo CHtml::error($productionReceive->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal Produksi', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $productionReceive->header,
                    'attribute' => 'date_production',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                ));
                ?>
                <?php echo CHtml::error($productionReceive->header, 'date_production'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::activeLabelEx($productionReceive->header, 'foreman'); ?>
                <?php echo CHtml::activeDropDownList($productionReceive->header, 'employee_id', CHtml::listData(Employee::model()->findAll(array('order' => 't.name')), 'id', 'name'), array('empty' => '-- Pilih Karyawan --',
                )); ?>
                <?php echo CHtml::error($productionReceive->header, 'employee_id'); ?>
            </div>


        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Bon Permintaan Bahan Baku #', ''); ?>
                <?php if ($productionReceive->header->isNewRecord): ?>
                    <?php echo CHtml::activeTextField($productionReceive->header, 'production_request_header_id', array('readonly' => true, 'onclick' => '$("#production-request-header-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#production-request-header-dialog").dialog("open"); return false; }')); ?>
                    <?php echo CHtml::openTag('span', array('id' => 'production_request_header_codeNumber')); ?>
                    <?php echo CHtml::encode(CHtml::value($productionReceive->header, 'productionRequest.codeNumber')); ?>
                    <?php echo CHtml::closeTag('span'); ?>
                    <?php echo CHtml::error($productionReceive->header, 'production_request_header_id'); ?>

                    <?php
                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                        'id' => 'production-request-header-dialog',
                        // additional javascript options for the dialog plugin
                        'options' => array(
                            'title' => 'Production Request',
                            'autoOpen' => false,
                            'width' => 'auto',
                            'modal' => true,
                        ),
                    ));
                    ?>
                    <?php
                    $this->widget('zii.widgets.grid.CGridView', array(
                        'id' => 'production-request-header-grid',
                        'dataProvider' => $dataProvider,
                        'filter' => $productionRequestHeader,
                        'selectionChanged' => 'js:function(id) {
							$("#' . CHtml::activeId($productionReceive->header, 'production_request_header_id') . '").val($.fn.yiiGridView.getSelection(id));
							$("#production-request-header-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#production_request_header_codeNumber").html("");
								$("#production_request_header_date").html("");
								
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('ajaxJsonProductionRequest', array('id' => $productionReceive->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#production_request_header_codeNumber").html(data.production_request_header_codeNumber);
										$("#production_request_header_date").html(data.production_request_header_date);
										
										
									},
								});
                                                                
                                                                $.ajax({
									type: "POST",
									url: "' . CController::createUrl('AjaxHtmlAddDetail', array('id' => $productionReceive->header->id)) . '",
									data: $("form").serialize(),
									success: function(html) {
										$("#detail_div").html(html);
									},
								});
							}
							
						}',
                        'columns' => array(
                            array(
                                'name' => 'cn_ordinal',
                                'header' => 'Production Request #',
                                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($productionRequestHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                                '<div style="display: inline-block"> &nbsp; /' . ProductionRequestHeader::CN_CONSTANT . '/ &nbsp; </div>' .
                                '<div style="display: inline-block">' . CHtml::activeDropDownList($productionRequestHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
                                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                                '<div style="display: inline-block">' . CHtml::activeTextField($productionRequestHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                                'value' => '$data->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)',
                                'htmlOptions' => array('style' => 'width: 200px'),
                            ),
                            array(
                                'header' => 'Tanggal',
                                'name' => 'date_production',
                                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date_production)'
                            ),
                        ),
                    ));
                    ?>
                    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
                <?php else: ?>
                    <?php echo CHtml::encode($productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)); ?>
                    <?php echo CHtml::activeHiddenField($productionReceive->header, 'production_request_header_id'); ?>
                <?php endif; ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', ''); ?>
                <span id="production_request_header_date">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($productionReceive->header, 'productionRequestHeader.date_production'))); ?>
                </span>
            </div>


            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($productionReceive->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($productionReceive->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::error($productionReceive->header, 'error'); ?>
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
        <?php $this->renderPartial('_detail', array('productionReceive' => $productionReceive)); ?>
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
			url: "' . CController::createUrl('ajaxHtmlAddDetail', array('id' => $productionReceive->header->id,)) . '",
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

