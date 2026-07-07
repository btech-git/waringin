<?php
Yii::app()->clientScript->registerScript('memo', '
    $("#header").addClass("hide");
    $("#mainmenu").addClass("hide");
    $(".breadcrumbs").addClass("hide");
    $("#footer").addClass("hide");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
    .hcolumn1 { width: 50% }
    .hcolumn2 { width: 50% }

    .hcolumn1header { width: 35% }
    .hcolumn1value { width: 65% }
    .hcolumn2header { width: 35% }
    .hcolumn2value { width: 65% }

    .sig1 { width: 50% }
    .sig2 { width: 50% }
');
?>

<div id="memoheader">
    <div style="font-size: larger"><?php //echo Yii::app()->name; ?></div>
    <div style="font-size: 2.5em">Nota Pembelian Bahan</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Invoice #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($model->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($model, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Supplier</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.supplier.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Alamat</div>
                    <div class="divtablecell info hcolumn2value"><?php echo nl2br(CHtml::encode(CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.supplier.address'))); ?></div>
                </div>
            </div>
        </div>

        <div class="divtablecell hcolumn2">
            <div class="divtable">

                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">PO #</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode($model->classifyHeader->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Tanggal PO</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Penerimaan #</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode($model->classifyHeader->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Tanggal Terima</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($model, 'classifyHeader.receiveHeader.date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Lebih Bayar?</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($model, 'isExtraPaid')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr class="theader">
        <th style="width: 3%">No.</th>
        <th>Kategori</th>
        <th style="width: 10%">Jumlah</th>
        <th style="width: 15%" colspan="2">Harga Satuan</th>
        <th style="width: 15%" colspan="2">Total</th>
    </tr>
    <?php $nomor = 1; ?><?php $productCategoryId = 0; ?>
    <?php //if (isset($model->classifyHeader)): ?>
        <?php //if (isset($model->classifyHeader->classifyDetails)): ?>
            <?php foreach ($model->purchaseInvoiceDetails(array('order' => 'product.product_category_id', 'with' => array('classifyDetail' => array('with' => array('product'))))) as $detail): ?>
                <?php if ($productCategoryId != CHtml::value($detail, 'classifyDetail.product.product_category_id')): ?>
                    <tr class="titems">
                        <td style="text-align: center;"><?php echo $nomor; ?></td>
                        <td style="text-align: center;"><!--product category name-->
                            <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?>
                        </td>
                        <td style="text-align: center;"><!--weight classified-->
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->classifyHeader->getTotalProductPlusSackWeight(
                            CHtml::value($detail, 'classifyDetail.product.product_category_id')))); ?>
                        </td>

                        <td style="text-align: right; border-right: 0px solid;">Rp</td>
                        <td style="text-align: right; border-left: 0px solid;"><!--harga satuan-->
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
                        </td>
                        <td style="text-align: right; border-right: 0px solid;">Rp</td>
                        <td style="text-align: right; border-left: 0px solid;"><!--total-->
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->getSubTotalPurchaseDetailByUpdate(CHtml::value($detail, 'classifyDetail.product.product_category_id')))); ?>
                        </td>
                    </tr>
                    <?php $nomor++; ?>
                <?php endif; ?>
                <?php $productCategoryId = CHtml::value($detail, 'classifyDetail.product.product_category_id'); ?>
            <?php endforeach; ?>
        <?php //endif; ?>
    <?php //endif; ?>
</table>

<table class="memo">
    <tr class="theader">
        <th style="width: 5%">No.</th>
        <th>Retur</th>
        <th style="width: 10%">Berat</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php if (isset($model->classifyHeader)): ?>
        <?php if (isset($model->classifyHeader->classifyDetails)): ?>
            <?php foreach ($model->classifyHeader->classifyWastes as $i => $waste): ?>
                <tr class="titems">
                    <td style="text-align: center;"><?php echo $nomor; ?></td>
                    <td><!--product category-->
                        <?php echo CHtml::encode(CHtml::value($waste, 'productWaste.name')); ?>
                    </td>

                    <td style="text-align: right;"><!--weight label-->
                        <?php echo CHtml::encode(CHtml::value($waste, 'weight')); ?>
                    </td>
                </tr>
                <?php $nomor++; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</table>

<table style="border-top: 2px solid; border-left: 2px solid; border-right: 2px solid;">
    <?php /*$productCategoryId = 0; ?>
    <?php foreach ($model->purchaseInvoiceDetails as $detail): ?>
        <?php if ($productCategoryId != CHtml::value($detail, 'classifyDetail.product.product_category_id')): //to prevent making <tr> of same category?>
            <tr>
                <td style="text-align: right; font-weight: bold;">
                    Berat <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?>
                </td>
                <td style="text-align: right; font-weight: bold;">
                    <?php echo ($model->classifyHeader != NULL) ? 
						CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->classifyHeader->getPurchaseDetailSackWeight(
						CHtml::value($detail, 'classifyDetail.product.product_category_id')))) : 
						0.00;
                    ?>
                </td>
                <td style="text-align: right; font-weight: bold; border-right: 2px solid;">
                    Total <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?>
                </td>
                <td style="text-align: right; ">Rp</td>
                <td style="text-align: right;font-weight: bold; border-bottom: 0px solid;">
                    <span id="total_weight_detail_<?php echo CHtml::value($detail, 'classifyDetail.product.product_category_id'); ?>">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $model->getSubTotalPurchaseDetailByUpdate(CHtml::value($detail, 'classifyDetail.product.product_category_id')))); ?>
                    </span>
                </td>
            </tr>
        <?php endif; ?>
        <?php $productCategoryId = CHtml::value($detail, 'classifyDetail.product.product_category_id'); ?>
    <?php endforeach; */?>

    <tr>
        <td style="font-weight: bold; text-align:right; border-right: 2px solid; ">Total Berat Retur</td>
        <td style="text-align: right">KG</td>
        <td style="font-weight: bold; text-align:right; width: 10%;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalWaste'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right; border-right: 2px solid">Sub Total</td>
        <td style="text-align: right; border-top: 1px solid; border-bottom: 1px solid;">Rp</td>
        <td style="text-align:right; border-top: 1px solid; border-bottom: 1px solid; width: 10%;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'totalClassifyByUpdate'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right; border-right: 2px solid;">Lain-lain</td>
        <td style="text-align: right; border-top: 0px solid; border-bottom: 1px solid;">Rp</td>
        <td style="text-align:right; border-bottom: 1px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'miscellaneous_fee'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right; border-right: 2px solid;">DP 1</td>
        <td style="text-align: right; border-top: 0px solid; border-bottom: 1px solid;">Rp</td>
        <td style="text-align:right; border-bottom: 1px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right; border-right: 2px solid;">DP 2</td>
        <td style="text-align: right; border-top: 0px solid; border-bottom: 1px solid;">Rp</td>
        <td style="text-align:right; border-bottom: 1px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'downpayment_2'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right; border-bottom: 2px solid; border-right: 2px solid;">Grand Total</td>
        <td style="text-align: right; border-top: 0px solid; border-bottom: 2px solid;">Rp</td>
        <td style="font-weight: bold; text-align: right; border-bottom: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($model, 'grandTotalByUpdate'))); ?>
        </td>
    </tr>
</table>

<div class="memoCatatan">Catatan: <?php echo CHtml::encode(CHtml::value($model, 'note')); ?></div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">

        <div  class="divtablecell sig1">
            <div>Hormat Kami,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($model, 'employeeIdAuthorized.name'));       ?></div>
        </div>
        <div class="divtablecell sig2">
            <div >Supplier,</div>
        </div>
    </div>
</div>
