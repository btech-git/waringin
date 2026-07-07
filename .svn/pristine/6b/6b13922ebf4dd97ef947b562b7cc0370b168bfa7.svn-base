<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center;">Satuan</th>
        <th style="text-align: center;">Quantity Terima</th>
        <th style="text-align: center;">Harga</th>
        <th style="text-align: center;">Total</th>
    </tr>

    <?php if ($purchaseInvoiceItem->header->receiveHeader != null): //prevent error if empty relation?>
        <?php foreach ($purchaseInvoiceItem->header->receiveHeader->receiveDetailItems as $i => $detail): ?>	
            <tr style="background-color: azure;">
                <!--nama barang-->
                <td>
                    <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.product_name')); ?>
                </td>

                <!--satuan-->
                <td style="text-align:center;">
                    <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.unit.name')); ?>
                </td>

                <!--quantity receive-->
                <td style="text-align: center;">
                    <?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?>
                </td>

                <!--unit price-->
                <td style="text-align: center;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'purchaseDetailItem.unit_price'))); ?>
                </td>

                <!--total-->
                <td style="text-align: right;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchaseInvoiceItem->header->getTotalPerItem($detail->id))); ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    <tr style="background-color: aquamarine;">
        <td style="font-weight: bold; text-align: right;" colspan="4">Total Invoice</td>
        <td style="font-weight: bold; text-align: right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceItem->header, 'totalInvoice'))); ?>
        </td>
    </tr>
    <tr style="background-color: aquamarine;">
        <td style="font-weight: bold; text-align: right;" colspan="4">DP 1</td>
        <td style="font-weight: bold; text-align: right;">
            <?php echo CHtml::activeHiddenField($purchaseInvoiceItem->header, 'downpayment_1'); ?>
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceItem->header, 'downpayment_1'))); ?>
        </td>
    </tr>
</table>