<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Item</th>
        <th style="text-align: center; width: 15%">Quantity</th>
        <th style="text-align: center; width: 15%">Satuan</th>
        <th style="text-align: center; width: 15%" colspan="2">Unit Price</th>
        <th style="text-align: center; width: 15%" colspan="2">Total</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($purchaseItem->details as $i => $detail): ?>
        <?php $itemId = CHtml::value($detail, 'item_id'); ?>

        <?php if ($lastId !== $itemId && $lastId !== ''): ?>
            <tr>
                <td colspan="8" style="border-top: thin solid ; background-color: azure;"></td>
            </tr>
        <?php endif; ?>

        <tr style="background-color: azure">
            <!--nama item-->
            <td style="text-align: center;">
                <?php echo CHtml::activeTextField($detail, "[$i]product_name", array('size' => 40)); ?>
            </td>

            <!--quantity-->
            <td style="text-align: center;">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchaseItem->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_quantity").html(data.totalQuantity);
							$("#total_' . $i . '").html(data.total);
							$("#sub_total").html(data.subTotal);
                            $("#grand_total").html(data.grandTotal);
						}',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>

            <!--satuan-->
            <td style="text-align: center;">
                <?php echo CHtml::activeDropDownList($detail, "[$i]unit_id", CHtml::listData(Unit::model()->findAll(), 'id', 'name')); ?>
            </td>

            <td style="text-align: right;">Rp</td>
            <!--unit price-->
            <td style="text-align: center;">
                <?php
                echo CHtml::activeTextField($detail, "[$i]unit_price", array('size' => 5, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchaseItem->header->id, 'index' => $i)),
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

            <td style="text-align: right;">Rp</td>

            <td style="text-align: right;">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                </span>
            </td>

            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $purchaseItem->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    ));
                    ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php $lastId = $itemId; ?>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td style="font-weight: bold; text-align:right;">
            Total Berat
        </td>
        <td style="font-weight: bold; text-align: center;">
            <span id="total_quantity">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'totalQuantity'))); ?>
            </span>
        </td>
        <td></td>
        <td></td>
        <td style="font-weight: bold; text-align: right;">Sub Total</td>
        <td style="text-align: right; font-weight: bold; ">Rp</td>
        <td style="font-weight: bold; text-align: right;">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'subTotal'))); ?>
            </span>
        </td>
        <td></td>
    </tr>

    <tr>
        <td style="text-align: right" colspan="4">
            DP 1:
        </td>

        <td>
            <?php
            echo CHtml::activeTextField($purchaseItem->header, 'downpayment_1', array(
                'size' => 10,
                'maxLength' => 18,
                'onchange' =>
                CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchaseItem->header->id)),
                    'success' => 'function(data) {
							$("#grand_total").html(data.grandTotal);
						}',
                ))
            ));
            ?>
        </td>
    </tr>
</table>

