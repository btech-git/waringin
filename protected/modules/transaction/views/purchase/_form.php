<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Pembelian #', false); ?>
                <?php echo CHtml::encode($purchase->header->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchase->header,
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
                <?php echo CHtml::error($purchase->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php if ($purchase->header->isNewRecord): ?>
                    <?php
                    echo CHtml::activeTextField($purchase->header, 'supplier_id', array(
                        'readonly' => true,
                        'onclick' => '$("#supplier-dialog").dialog("open"); return false;',
                        'onkeypress' => 'if (event.keyCode == 13) { $("#supplier-dialog").dialog("open"); return false; }'
                    ));
                    ?>
                    <?php echo CHtml::error($purchase->header, 'supplier_id'); ?>

                    <?php
                    $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                        'id' => 'supplier-dialog',
                        // additional javascript options for the dialog plugin
                        'options' => array(
                            'title' => 'Supplier',
                            'autoOpen' => false,
                            'width' => 'auto',
                            'modal' => true,
                        ),
                    ));
                    ?>
                    <?php
                    $this->widget('zii.widgets.grid.CGridView', array(
                        'id' => 'supplier-grid',
                        'dataProvider' => $supplier->searchSortedByCompany(),
                        'filter' => $supplier,
                        'selectionChanged' => 'js:function(id) {
                            $("#' . CHtml::activeId($purchase->header, 'supplier_id') . '").val($.fn.yiiGridView.getSelection(id));
                            $("#supplier-dialog").dialog("close");
                            if ($.fn.yiiGridView.getSelection(id) == "")
                            {
                                $("#supplier_name").html("");
                                $("#supplier_company").html("");
                                $("#supplier_address").html("");

                            }
                            else
                            {
                                $.ajax({
                                    type: "POST",
                                    dataType: "JSON",
                                    url: "' . CController::createUrl('ajaxJsonSupplier', array('id' => $purchase->header->id)) . '",
                                    data: $("form").serialize(),
                                    success: function(data) {
                                        $("#supplier_name").html(data.supplier_name);
                                        $("#supplier_company").html(data.supplier_company);
                                        $("#supplier_address").html(data.supplier_address);
                                    },
                                });
                                $.ajax({
                                    type: "POST",
                                    data: $("form").serialize(),
                                    url: "' . CController::createUrl('ajaxHtmlUpdateAllUnitPrice', array('id' => $purchase->header->id)) . '",
                                    success: function(html) { $("#detail_div").html(html); },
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
                <?php endif; ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Nama', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
                <?php echo CHtml::encode(CHtml::value($purchase->header, 'supplier.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
                <?php echo CHtml::encode(CHtml::value($purchase->header, 'supplier.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Alamat', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_address')); ?>
                <?php echo CHtml::encode(CHtml::value($purchase->header, 'supplier.address')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Pengiriman', ''); ?>
                <?php
                echo CHtml::activeDropDownList($purchase->header, 'is_delivered', array(
                    0 => 'Ambil Sendiri',
                    1 => 'Diantar'
                ));
                ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($purchase->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchase->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />
    
    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchase' => $purchase)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->
