<table>
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 20%">Kategori</th>
        <th style="text-align: center; width: 10%">Berat</th>
        <th style="text-align: center; width: 15%" colspan="2">Harga Satuan</th>
        <th style="text-align: center; width: 15%" colspan="2">Total</th>
    </tr>
    <?php $lastId = ''; ?>

    <?php foreach ($purchaseInvoice->details as $i => $detail): ?>
        <?php $productCategoryId = CHtml::value($detail, 'classifyDetail.product.product_category_id'); ?>

        <?php if ($lastId !== $productCategoryId && $lastId !== ''): ?>
            <tr>
                <td colspan="7" style="border-top: thin solid ; background-color: azure;"></td>
            </tr>
        <?php endif; ?>
        <tr style="background-color: azure">
            <!--product name-->
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]classify_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.name')); ?>
            </td>

            <!--product category-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?>
            </td>

            <!--weight-->
            <td style="text-align: center">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'classifyDetail.weight'))); ?>
            </td>

            <!--harga satuan-->
            <td style="text-align: right;">Rp</td>
            <td style="text-align: center">

                <?php
                echo CHtml::activeTextField($detail, "[$i]unit_price", array(
                    'size' => 10,
                    'maxlength' => 30,
                    'style' => 'text-align:right;',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchaseInvoice->header->id, 'index' => $i, 'productCategoryIdTop' => CHtml::value($detail, 'classifyDetail.product.product_category_id'))),
                        'success' => 'function(data) {
									$("#total_' . $i . '").html(data.total);
									$("#total_product_category_top_' . CHtml::value($detail, 'classifyDetail.product.product_category_id') . '").html(data.totalProductCategoryTop);
									$("#total_classify").html(data.totalClassify);
									$("#total_detail_' . $detail->classifyDetail->product->product_category_id . '").html(data.totalDetail);
									$("#grand_total").html(data.grandTotal);
								}'
                    ))
                ));
                ?>
                <?php echo CHtml::error($detail, 'weight_label'); ?>



            </td>
            <td style="text-align: right;">Rp</td>
            <td style="text-align: right">

                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                </span>


            </td>
        </tr>
        <?php if ($lastId != $productCategoryId || $lastId == ''): ?>
            <?php $lastId = $productCategoryId; ?>
        <?php endif; ?>
    <?php endforeach; ?>

</table>

<table>
    <tr style="background-color: skyblue">
        <th style="text-align: center">Sampah</th>
        <th style="text-align: center;">Berat (kg)</th>
<!--        <th style="text-align: center;">Air (kg)</th>
        <th style="text-align: center;">PVC (kg)</th>
        <th style="text-align: center;">Botol (kg)</th>
        <th style="text-align: center;">Karung (kg)</th>
        <th style="text-align: center;">Lain2 (kg)</th>
        <th style="text-align: center;">Total (kg)</th>-->
<!--		<th style="text-align: center;">Harga Satuan</th>
        <th style="text-align: center;">Total (Rp)</th>-->
    </tr>

    <?php if (isset($purchaseInvoice->header->classifyHeader)): ?>
        <?php if (isset($purchaseInvoice->header->classifyHeader->classifyDetails)): ?>
            <?php foreach ($purchaseInvoice->header->classifyHeader->classifyWastes as $waste): ?>
                <tr style="background-color: azure">
                    <td><!--product category-->
                        <?php echo CHtml::encode(CHtml::value($waste, 'productWaste.name')); ?>
                    </td>

                    <td style="text-align: right;"><!--weight label-->
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($waste, 'weight'))); ?>
                    </td>
<!--
                    <td style="text-align: right;">weight water
                        <?php /*echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($waste, 'weight_water'))); ?>
                    </td>

                    <td style="text-align: right;">weight pvc
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($waste, 'weight_pvc'))); ?>
                    </td>

                    <td style="text-align: right;">weight bottle
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($waste, 'weight_bottle'))); ?>
                    </td>

                    <td style="text-align: right;">weight sack
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($waste, 'weight_sack'))); ?>
                    </td>

                    <td style="text-align: right;">weight other
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($waste, 'weight_others'))); ?>
                    </td>

                    <td style="text-align: right;">total
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($waste, 'totalWeight'))); */?>
                    </td>-->

                                                            <!--					<td style="text-align: right;">unit price
                    <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
                    //CHtml::value($waste, 'receiveDetail.purchaseDetail.unit_price')));  ?>
                                                            </td>

                                                            <td style="text-align: right;">total amount
                    <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
                    //CHtml::value($waste, 'totalAmount')));  ?>
                                                            </td>-->
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</table>

<table style="background-color: aquamarine">
    <?php $productCategoryId = 0; ?>
    <?php foreach ($purchaseInvoice->details as $detail): ?>
        <?php if ($productCategoryId != CHtml::value($detail, 'classifyDetail.product.product_category_id')): //to prevent making <tr> of same category?>
            <tr>
                <td style="text-align: right; font-weight: bold;">
                    Berat <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?>
                </td>

                <td style="text-align: right; font-weight: bold;">
                    <?php echo ($purchaseInvoice->header->classifyHeader != NULL) ? CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->classifyHeader->getTotalPurchaseDetailWeight(
                        CHtml::value($detail, 'classifyDetail.product.product_category_id')))) : 'No Classify Header';
                    ?>
                </td>

                <td style="text-align:right; width: 10%;">
                    <?php echo ($purchaseInvoice->header->classifyHeader != NULL) ?
                        CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->classifyHeader->getPurchaseDetailSackWeight(
                        CHtml::value($detail, 'classifyDetail.product.product_category_id')))) : 0.00;
                    ?>
                </td>

                <td style="text-align:right; width: 10%;">
                    <?php echo ($purchaseInvoice->header->classifyHeader != NULL) ?
                        CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->classifyHeader->getTotalProductPlusSackWeight(
                        CHtml::value($detail, 'classifyDetail.product.product_category_id')))) : 0.00;
                    ?>
                </td>

                <td style="text-align: right; font-weight: bold;">Harga
                    <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?>
                </td>
                <td style="text-align: right; width: 2%;">Rp</td>
                <td style="text-align: right;font-weight: bold;">
                    <span id="total_product_category_top_<?php echo CHtml::value($detail, 'classifyDetail.product.product_category_id'); ?>">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->getSubTotalPurchaseDetailByUpdate(CHtml::value($detail, 'classifyDetail.product.product_category_id')))); ?>

                    </span>
                </td>
            </tr>
        <?php endif; ?>
        <?php $productCategoryId = CHtml::value($detail, 'classifyDetail.product.product_category_id'); ?>
    <?php endforeach; ?>

    <tr>
        <td style="font-weight: bold; text-align:right;">Berat Waste</td>
        <td style="font-weight: bold; text-align:right; width: 10%;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->header, 'totalWaste'))); ?>
        </td>
        <td style="text-align:right; width: 10%;">
            <?php echo ($purchaseInvoice->header->classifyHeader != NULL) ?
                CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->header, 'totalWaste'))) : 0.00;
            ?>
        </td>
        <td style="text-align:right; width: 10%;">
            <?php echo ($purchaseInvoice->header->classifyHeader != NULL) ?
                CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->header, 'totalWaste'))) : 0.00;
            ?>
        </td>
        <td style="font-weight: bold; text-align:right; width: 15%;">Total Harga Sortir</td>
        <td style="text-align: right; width: 2%;">Rp</td>
        <td style="text-align: right; border-top: 1px solid; width: 10%;">
            <span id="total_classify">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->header, 'totalClassifyByUpdate'))); ?>
            </span>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;">Total Berat</td>
        <td style="border-top: 1px solid; font-weight: bold; text-align:right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice, 'totalWeight'))); ?>
        </td>
        <td></td>
        <td style="border-top: 1px solid; font-weight: bold; text-align:right;">
            <?php echo ($purchaseInvoice->header->classifyHeader != NULL) ?
                CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoice->header->classifyHeader->grandTotalWeightWithSack)) : 0.00;
            ?>
        </td>
        <td style="font-weight: bold; text-align:right;">Biaya Lain-lain</td>
        <td style="text-align: right; width: 2%;">Rp</td>
        <td style="text-align:right;">
            + <?php echo CHtml::activeTextField($purchaseInvoice->header, 'miscellaneous_fee', array('style' => 'text-align: right', 'size' => 10, 'maxLength' => 18,
                'onchange' => '
					$.ajax({
						type: "POST",
						dataType: "JSON",
						url: "' . CController::createUrl('ajaxJsonTotalMiscellaneous', array('id' => $purchaseInvoice->header->id)) . '",
						data: $("form").serialize(),
						success: function(data) {
							$("#grand_total").html(data.grandTotal);
                            $("#sub_total").html(data.subTotal);
						}
					})
			')); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;" colspan="5">Nilai Total</td>
        <td style="text-align: right; width: 2%;">Rp</td>
        <td style="border-top: 1px solid; text-align:right;">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->header, 'subTotalByUpdate'))); ?>
            </span>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right" colspan="5">DP 1</td>
        <td style="text-align: right; width: 2%;">Rp</td>
        <td style="text-align:right;">- <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->header, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1'))); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align: right;" colspan="5">DP 2</td>
        <td style="text-align: right; width: 2%;">Rp</td>
        <td style="text-align: right">			
            - <?php echo CHtml::activeTextField($purchaseInvoice->header, 'downpayment_2', array('size' => 10, 'maxLength' => 18,
                'style' => 'text-align: right',
                'maxLength' => 18,
                'onchange' =>
                CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTotalMiscellaneous', array('id' => $purchaseInvoice->header->id)),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grandTotal);
                    }',
                ))
            )); ?>
        </td>
    </tr>

    <tr>
        <td style="font-weight: bold; text-align:right;" colspan="5">Grand Total</td>
        <td style="text-align: right; width: 2%;">Rp</td>
        <td style="border-top: 1px solid; font-weight: bold; text-align: right;">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoice->header, 'grandTotalByUpdate'))); ?>
            </span>
        </td>
    </tr>
</table>