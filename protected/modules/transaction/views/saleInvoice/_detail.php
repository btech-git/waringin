<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 5%">Quantity</th>
        <th style="text-align: center; width: 10%">Harga</th>
        <th style="text-align: center; width: 15%">Total</th>
    </tr>

    <?php
    foreach ($delivery->deliveryDetails(array(
        'condition' => 'deliveryDetails.is_inactive = 0'
    )) as $i => $detail):
        ?>

        <tr>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.name')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?> </td>
            <td style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'saleDetail.unit_price'))); ?> </td>
            <td style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?> </td>
        </tr>

    <?php endforeach; ?>

    <tr style="background-color: aquamarine">
        <td style="text-align:right; font-weight:  bold;"  colspan="3">
            Sub Total
        </td>
        <td style="text-align: right;font-weight:  bold;">

            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($delivery, 'subTotal'))); ?>

        </td>

    </tr>

</table>
