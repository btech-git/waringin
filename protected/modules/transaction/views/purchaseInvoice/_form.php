<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($purchaseInvoice->header, ''); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Purchase Invoice #', false); ?>
                <?php echo CHtml::encode($purchaseInvoice->header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchaseInvoice->header,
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
                <?php echo CHtml::error($purchaseInvoice->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Jatuh Tempo', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchaseInvoice->header,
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
                <?php echo CHtml::error($purchaseInvoice->header, 'due_date'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($purchaseInvoice->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
			<?php if ($purchaseInvoice->header->isNewRecord): ?>
                <div class="row">
                    <?php echo CHtml::label('Cari Pembelian', ''); ?>
                    <?php
                    echo CHtml::activeTextField($purchaseInvoice->header, 'classify_header_id', array(
                        'readonly' => true,
                        'onclick' => '$("#classify-header-dialog").dialog("open"); return false;',
                        'onkeypress' => 'if (event.keyCode == 13) { $("#classify-header-dialog").dialog("open"); return false; }'
                    ));
                    ?>
                    <?php echo CHtml::error($purchaseInvoice->header, 'classify_header_id'); ?>

                    <?php
                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                        'id' => 'classify-header-dialog',
                        // additional javascript options for the dialog plugin
                        'options' => array(
                            'title' => 'Classify',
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
							$("#' . CHtml::activeId($purchaseInvoice->header, 'classify_header_id') . '").val($.fn.yiiGridView.getSelection(id));
							$("#classify-header-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#purchase_number").html("");
								$("#purchase_date").html("");
								$("#receive_number").html("");
								$("#receive_date").html("");
								$("#classify_number").html("");
								$("#classify_date").html("");
								$("#supplier_company").html("");
								$("#classify_delivery").html("");

							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('ajaxJsonClassifyHeader', array('id' => $purchaseInvoice->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#purchase_number").html(data.purchaseHeaderNumber);
										$("#purchase_date").html(data.purchaseHeaderDate);
										$("#receive_number").html(data.receiveHeaderNumber);
										$("#receive_date").html(data.receiveHeaderDate);
										$("#classify_number").html(data.classifyHeaderNumber);
										$("#classify_date").html(data.classifyHeaderDate);
										$("#supplier_company").html(data.supplierCompany);
										$("#classify_delivery").html(data.classifyHeaderDelivery);
									},
								});
							}

							$.ajax({
								type: "POST",
								url: "' . CController::createUrl('ajaxHtmlAddDetail', array('id' => $purchaseInvoice->header->id)) . '",
								data: $("form").serialize(),
								success: function(html) {
									$("#detail_div").html(html);
								},
							});
						}',
                        'columns' => array(
                            'receiveHeader.purchaseHeader.supplier.company',
                            array(
                                'header' => 'PO #',
                                'value' => '$data->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)',
                                'htmlOptions' => array('style' => 'width: 200px'),
                            ),
                            array(
                                'header' => 'Tanggal PO',
                                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->receiveHeader->purchaseHeader->date)'
                            ),
                            array(
                                'header' => 'Terima #',
                                'value' => '$data->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT)',
                                'htmlOptions' => array('style' => 'width: 200px'),
                            ),
                            array(
                                'header' => 'Tanggal Terima',
                                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->receiveHeader->date)'
                            ),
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
                                'header' => 'Tanggal',
                                'name' => 'date',
                                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
                            ),
                            'note'
                        ),
                    ));
                    ?>
                    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
                <?php
                echo CHtml::encode(isset($purchaseInvoice->header->classifyHeader->receiveHeader->purchaseHeader) ? $purchaseInvoice->header->classifyHeader->receiveHeader->purchaseHeader->supplier->company : '');
                ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('PO #', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'purchase_number')); ?>
                <?php
                echo CHtml::encode(isset($purchaseInvoice->header->classifyHeader->receiveHeader->purchaseHeader) ?
                                $purchaseInvoice->header->classifyHeader->receiveHeader->purchaseHeader->purchaseDetailItems != null ?
                                        $purchaseInvoice->header->classifyHeader->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_ITEM) :
                                        $purchaseInvoice->header->classifyHeader->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)  : ''
                );
                ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal PO', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'purchase_date')); ?>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($purchaseInvoice->header, 'classifyHeader.receiveHeader.purchaseHeader.date'))); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Penerimaan #', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'receive_number')); ?>
                <?php
                echo CHtml::encode(isset($purchaseInvoice->header->classifyHeader->receiveHeader) ? $purchaseInvoice->header->classifyHeader->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT) : '');
                ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal Terima', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'receive_date')); ?>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($purchaseInvoice->header, 'classifyHeader.receiveHeader.date'))); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Sortir #', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'classify_number')); ?>
                <?php
                echo CHtml::encode(isset($purchaseInvoice->header->classifyHeader) ? $purchaseInvoice->header->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT) : '');
                ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal Sortir', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'classify_date')); ?>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($purchaseInvoice->header, 'classifyHeader.date'))); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Delivery', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'classify_delivery')); ?>
                <?php
                echo (CHtml::value($purchaseInvoice->header, 'classifyHeader.receiveHeader.purchaseHeader.is_delivered')) ? CHtml::encode($purchaseInvoice->header->classifyHeader->receiveHeader->purchaseHeader->getStatusDelivery(CHtml::value($purchaseInvoice->header, 'classifyHeader.receiveHeader.purchaseHeader.is_delivered'))) : '';
                ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::error($purchaseInvoice->header, 'error'); ?>
    </div>

    <?php if ($purchaseInvoice->header->isNewRecord): ?>
        <div id="detail_div">
            <?php $this->renderPartial('_detail', array('purchaseInvoice' => $purchaseInvoice)); ?>
        </div>
    <?php else : ?>
        <div id="detail_div">
            <?php $this->renderPartial('_detail_update', array('purchaseInvoice' => $purchaseInvoice)); ?>
        </div>
    <?php endif; ?>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>
</div><!-- form -->