<div class="form">

    <?php echo CHtml::beginForm(); ?>

    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Bukti Pengiriman Bahan Produksi #', false); ?>
                <?php echo CHtml::encode($productionMaterial->header->getCodeNumber(ProductionMaterialHeader::CN_CONSTANT)); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal Pengiriman', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $productionMaterial->header,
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
                <?php echo CHtml::error($productionMaterial->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($productionMaterial->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($productionMaterial->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Bon Permintaan Bahan Baku #', ''); ?>
                <?php if ($productionMaterial->header->isNewRecord): ?>
                    <?php echo CHtml::activeTextField($productionMaterial->header, 'production_request_header_id', array('readonly' => true, 'onclick' => '$("#production-request-header-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#production-request-header-dialog").dialog("open"); return false; }')); ?>
                    <?php echo CHtml::openTag('span', array('id' => 'production_request_header_code_number')); ?>
                    <?php echo CHtml::encode(($productionRequestHeader === null) ? '' : $productionRequestHeader->getCodeNumber(ProductionReceiveHeader::CN_CONSTANT)); ?>
                    <?php echo CHtml::closeTag('span'); ?>
                    <?php echo CHtml::error($productionMaterial->header, 'purchase_header_id'); ?>

                    <?php
                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                        'id' => 'production-request-header-dialog',
                        // additional javascript options for the dialog plugin
                        'options' => array(
                            'title' => 'Bon Permintaan Bahan Baku',
                            'autoOpen' => false,
                            'width' => 'auto',
                            'modal' => true,
                        ),
                    ));
                    ?>
                    <?php
                    $this->widget('zii.widgets.grid.CGridView', array(
                        'id' => 'production-request-header-grid',
                        'dataProvider' => $productionRequestHeaderDataProvider,
                        'filter' => $productionRequestHeader,
                        'selectionChanged' => 'js:function(id) {
							$("#' . CHtml::activeId($productionMaterial->header, 'production_request_header_id') . '").val($.fn.yiiGridView.getSelection(id));
							$("#production-request-header-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#production_request_header_code_number").html("");
								$("#production_request_header_date").html("");
				
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('AjaxJsonProductionRequest', array('id' => $productionMaterial->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#production_request_header_code_number").html(data.production_request_header_code_number);
										$("#production_request_header_date").html(data.production_request_header_date);
									},
								});
								
								$.ajax({
									type: "POST",
									url: "' . CController::createUrl('AjaxHtmlAddDetail', array('id' => $productionMaterial->header->id)) . '",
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
                                'header' => 'Bon Permintaan Bahan Baku #',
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
                    <?php echo CHtml::encode($productionMaterial->header->productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)); ?>
                    <?php echo CHtml::activeHiddenField($productionMaterial->header, 'production_request_header_id', array('value' => $productionMaterial->header->production_request_header_id)); ?>
                <?php endif; ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal Bon Permintaan Bahan Baku', ''); ?>
                <span id="production_request_header_date">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($productionMaterial->header, 'productionRequestHeader.date_production'))); ?>
                </span>
            </div>



        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::error($productionMaterial->header, 'error'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('productionMaterial' => $productionMaterial)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?', 'class' => 'btn_blue')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->
