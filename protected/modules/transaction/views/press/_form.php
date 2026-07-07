<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Press #', false); ?>
                <?php echo CHtml::encode($press->header->getCodeNumber(PressHeader::CN_CONSTANT)); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $press->header,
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
                <?php echo CHtml::error($press->header, 'date'); ?>
            </div>
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($press->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($press->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">

            <div class="row">
                <?php echo CHtml::label('Sortir #', ''); ?>
                <?php if ($press->header->isNewRecord): ?>
                    <?php echo CHtml::activeTextField($press->header, 'classify_header_id', array('readonly' => true, 'onclick' => '$("#classify-header-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#classify-header-dialog").dialog("open"); return false; }')); ?>
                    <?php echo CHtml::openTag('span', array('id' => 'classify_header_code_number')); ?>
                    <?php echo CHtml::encode(($classifyHeader === null) ? '' : $classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)); ?>
                    <?php echo CHtml::closeTag('span'); ?>
                    <?php echo CHtml::error($press->header, 'classify_header_id'); ?>

                    <?php
                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                        'id' => 'classify-header-dialog',
                        // additional javascript options for the dialog plugin
                        'options' => array(
                            'title' => 'Sortir',
                            'autoOpen' => false,
                            'width' => 'auto',
                            'modal' => true,
                        ),
                    ));
                    ?>
                    <?php
                    $this->widget('zii.widgets.grid.CGridView', array(
                        'id' => 'classify-header-grid',
                        'dataProvider' => $classifyHeaderDataProvider,
                        'filter' => $classifyHeader,
                        'selectionChanged' => 'js:function(id) {
							$("#' . CHtml::activeId($press->header, 'classify_header_id') . '").val($.fn.yiiGridView.getSelection(id));
							$("#classify-header-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#classify_header_code_number").html("");
								$("#classify_header_date").html("");
								$("#supplier_company").html("");
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('AjaxJsonClassify', array('id' => $press->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#classify_header_code_number").html(data.classify_header_code_number);
										$("#classify_header_date").html(data.classify_header_date);
										$("#supplier_company").html(data.supplier_company);
									},
								});
								
								$.ajax({
									type: "POST",
									url: "' . CController::createUrl('AjaxHtmlAddDetail', array('id' => $press->header->id)) . '",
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
                                'header' => 'Sortir #',
                                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($classifyHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                                '<div style="display: inline-block"> &nbsp; /' . ClassifyHeader::CN_CONSTANT . '/ &nbsp; </div>' .
                                '<div style="display: inline-block">' . CHtml::activeDropDownList($classifyHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
                                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                                '<div style="display: inline-block">' . CHtml::activeTextField($classifyHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                                'value' => '$data->getCodeNumber(ClassifyHeader::CN_CONSTANT)',
                                'htmlOptions' => array('style' => 'width: 200px'),
                            ),
                            array(
                                'name' => 'cn_ordinal',
                                'header' => 'Purchase #',
                                'filter' => false,
                                'value' => '$data->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)',
                                'htmlOptions' => array('style' => 'width: 200px'),
                            ),
                            array(
                                'header' => 'Tanggal',
                                'name' => 'date',
                                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
                            ),
                            array(
                                'header' => 'Supplier',
                                'filter' => CHtml::textField('SupplierCompany', $supplierCompany, array('maxLength' => 60, 'size' => 10)),
                                'value' => 'CHtml::value($data, "receiveHeader.purchaseHeader.supplier.company")',
                            ),
                        ),
                    ));
                    ?>
                    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
                <?php else: ?>
                    <?php echo CHtml::encode($press->header->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)); ?>
                    <?php echo CHtml::activeHiddenField($press->header, 'classify_header_id', array('value' => $press->header->classify_header_id)); ?>
                <?php endif; ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal Sortir', ''); ?>
                <span id="classify_header_date">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($press->header, 'classifyHeader.date'))); ?>
                </span>
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <span id="supplier_company">
                    <?php echo CHtml::encode(CHtml::value($press->header, 'classifyHeader.receiveHeader.purchaseHeader.supplier.company')); ?>
                </span>
            </div>


        </div>
    </div>
    <hr />

    <div class="row">
        <?php echo CHtml::error($press->header, 'error'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('press' => $press)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->


