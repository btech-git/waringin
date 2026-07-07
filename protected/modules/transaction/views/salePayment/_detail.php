<?php echo CHtml::error($salePayment->header, 'error'); ?>

<table style="border: 1px solid">
    <tr style="background-color: skyblue">

        <th style="text-align: center">Nama Akun</th>
        <th style="text-align: center; width: 10%">Jenis Bayar</th>
        <th style="text-align: center; width: 10%">Jmlh Bayar</th>
        <th style="text-align: center; width: 10%">Memo</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>
    <?php foreach ($salePayment->details as $i => $detail): ?>
        <tr style="background-color: azure">


            <td style="text-align: center; margin-left: 20%">
                <?php echo CHtml::activeHiddenField($detail, "[$i]account_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'account.name')); ?>
                <?php echo CHtml::error($detail, 'account_id'); ?>
            </td>
            <td style="text-align: center; margin-left: 20%">
                <?php echo CHtml::activeDropDownList($detail, "[$i]payment_type_id", CHtml::listData(PaymentType::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih --')); ?>
                <?php echo CHtml::error($detail, 'payment_type_id'); ?>
            </td>
            <td style="text-align:right; width: 20%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]amount", array(
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $salePayment->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#amount_' . $i . '").html(data.amount);
							$("#totalAmount").html(data.totalAmount);
                                                        $("#remaining").html(data.remaining);
						}',
                    )),
                ));
                ?>
                <div id="amount_<?php echo $i; ?>" style="text-align: left; font-size: smaller; margin-left: 15px;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?>
                </div>
                <?php echo CHtml::error($detail, 'amount'); ?>
            </td>
            <td style="text-align: center; width: 15%">
                <?php echo CHtml::activeTextField($detail, "[$i]memo", array('size' => 30, 'maxlength' => 60)); ?>
                <?php echo CHtml::error($detail, 'memo'); ?>
            </td>

            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $salePayment->header->id, 'index' => $i)),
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
        <td colspan="2" style="text-align: right; font-weight: bold">Total Receipt:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="sale_receipt_grand_total">    
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment->header->saleReceiptHeader, 'grand_total'))); ?>
            </span>    
        </td>
        <td colspan="2">&nbsp;</td>
    </tr>

    <tr style="background-color: aquamarine">
        <td colspan="2" style="text-align: right; font-weight: bold">Total Pembayaran:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="totalAmount">    
                - <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment, 'totalAmount'))); ?>
            </span>
        </td>
        <td colspan="2">&nbsp;</td>
    </tr>

    <tr style="background-color: aquamarine">
        <td colspan="2" style="text-align: right; font-weight: bold">Sisa Pembayaran:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="remaining">    
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($salePayment, 'remaining'))); ?>
            </span>
        </td>
        <td colspan="2">&nbsp;</td>
    </tr>




</table>
<?php
//echo CHtml::hiddenField('ReturnChoosen'); ?>