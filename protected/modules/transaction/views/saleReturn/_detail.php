<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 15%">Satuan</th>
        <th style="text-align: center; width: 15%">Quantity</th>
        <th style="text-align: center; width: 15%">Unit Price</th>
        <th style="text-align: center; width: 15%">Total</th>
    </tr>

    <?php foreach ($saleReturn->details as $i => $detail): ?>

        <tr style="background-color: azure">
            <!--product name-->
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]sale_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.name')); ?>
            </td>

            <!--unit-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.unit.name')); ?>
            </td>

            <!--quantity receive-->
            <td style="text-align: center">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxlength' => 10,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleReturn->header->id, 'index' => $i)),
                        'success' => 'function(data) {
									$("#total_' . $i . '").html(data.total);
									$("#sub_total").html(data.subTotal);
									
							}',
                    )),
                ));
                ?>				
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', floor(CHtml::value($detail, 'saleDetail.unit_price')))); ?>
            </td>

            <td style="text-align: center">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', floor(CHtml::value($detail, 'total')))); ?>
                </span>
            </td>
        </tr>

    <?php endforeach; ?>

    <tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight:  bold;"  colspan="4">
            Total
        </td>
        <td style="text-align: right;font-weight:  bold;">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleReturn->header, 'subTotal'))); ?>
            </span>
        </td>
    </tr>
</table>
