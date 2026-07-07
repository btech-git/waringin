<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
<!--        <th style="text-align: center">Satuan</th>
        <th style="text-align: center">Jumlah </th>-->
        <th style="text-align: center">Berat </th>
<!--        <th style="text-align: center">Total Berat </th>-->
        <th style="text-align: center">Unit Price </th>
        <th style="text-align: center">Total </th>
        <th style="text-align: center"></th>
    </tr>
    <?php foreach ($sale->details as $i => $detail): ?>

        <tr style="background-color: azure">
            <td style="width: auto">
                <?php echo CHtml::activeHiddenField($detail, "[$i]item_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'item.name')); ?>
            </td>
<!--            <td style="text-align: center; width: 10%">
                <?php /*echo CHtml::encode(CHtml::value($detail, 'item.unit.name')); ?>
            </td>

            <td style="text-align:center; width: 15%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxlength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $sale->header->id, 'index' => $i)),
                        'success' => 'function(data) {
								$("#total_' . $i . '").html(data.total);
                                                                $("#total_weight_' . $i . '").html(data.totalWeight);
								$("#sub_total").html(data.subTotal);
								$("#grand_total").html(data.grandTotal);
							}',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'quantity'); */?>
            </td>-->

            <td style="text-align:center; width: 15%">
                <?php
					echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxlength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $sale->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#total_' . $i . '").html(data.total);
							$("#sub_total").html(data.subTotal);
							$("#grand_total").html(data.grandTotal);
						}',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>
<!--
            <td style="text-align: right;">
                <span id="total_weight_<?php /*echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'totalWeight'))); */?>
                </span>
            </td>-->

            <td style="text-align:center; width: 15%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]unit_price", array('size' => 5, 'maxlength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $sale->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#total_' . $i . '").html(data.total);
							$("#sub_total").html(data.subTotal);
							$("#grand_total").html(data.grandTotal);
						}',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>

            <td style="text-align: right;">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                </span>
            </td>


            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveProduct', array('id' => $sale->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    ));
                    ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight:  bold;"  colspan="3">
            Total
        </td>
        <td style="text-align: right;font-weight:  bold;">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($sale->header, 'subTotal'))); ?>
            </span>
        </td>
        <td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight:  bold;"  colspan="3">
            Discount
            <?php
            echo CHtml::activeTextField($sale->header, 'discount', array('size' => 3, 'maxLength' => 3,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTotalBottom', array('id' => $sale->header->id)),
                    'success' => 'function(data) {
						$("#taxValue").html(data.taxValue);
						$("#grand_total").html(data.grandTotal);
						$("#discount_amount").html(data.discountAmount);
					
					}',
                )),
            ));
            ?>%
        </td>
        <td style="text-align: right;font-weight:  bold;">
            ( <span id="discount_amount">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->discountAmount)); ?>
            </span> )
        </td>
        <td></td>
    </tr>
<!--		<tr style="background-color: aquamarine">
            <td style="text-align:right; font-weight:  bold;"  colspan="4">
                    Shipping Fee
            </td>
            <td style="text-align: right;font-weight:  bold;">
                    +
    <?php
    //echo CHtml::activeTextField($sale->header, 'shipping_fee', array(
//				'onchange' => CHtml::ajax(array(
//					'type' => 'POST',
//					'dataType' => 'JSON',
//					'url' => CController::createUrl('ajaxJsonTotalBottom', array('id' => $sale->header->id)),
//					'success' => 'function(data) {
//						$("#taxValue").html(data.taxValue);
//						$("#grand_total").html(data.grandTotal);
//						$("#discount_amount").html(data.discountAmount);
//					}',
//				)),
//			)); 
    ?>	
            </td>
            <td></td>
    </tr>-->

<!--		<tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="4" style="text-align:right">
                PPN 
                <span id="taxPercentage">
    <?php //echo CHtml::encode(CHtml::value($sale, 'taxPercentage'));  ?>
                </span>
                %
        </td>
        <td style="text-align: right">
                <span id="taxValue">
    <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $sale->calculatedTax));  ?>
                </span>
        </td>
        <td></td>
</tr>-->

    <tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight:  bold;"  colspan="3">
            Grand Total
        </td>
        <td style="text-align: right;font-weight:  bold;">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($sale->header, 'grandTotal'))); ?>
            </span>
        </td>
        <td></td>
    </tr>
</table>

<!--<script>
        //hide total and ppn when page starts. Since the default value is non-tax, it will always hide the total and ppn.
        window.onload = hideShowTotalAndPpn();
        
        function hideShowTotalAndPpn()
        {
                var isTax = document.getElementById('SaleHeader_is_tax').value;
                
                if (isTax == 0){
                        
                        document.getElementById('tax_tr').style.display = 'none';
                }
                else{
                        
                        document.getElementById('tax_tr').style.display = '';
                }
        }
</script>-->
