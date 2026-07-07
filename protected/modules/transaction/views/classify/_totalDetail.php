<table style="border: 1px solid">
    <?php $productCategoryId = 0; ?>
    <?php foreach ($classify->details as $detail): ?>
        <?php if ($productCategoryId != CHtml::value($detail, 'product.product_category_id')): //to prevent making <tr> of same category?>
            <tr style="background-color: azure">
                <td style="text-align: right; font-weight: bold; width: 75%;">Total</td>
                <td style="font-weight: bold; width: 10%;">
                    <?php echo CHtml::encode(CHtml::value($detail, 'product.productCategory.name')); ?>
                </td>
                <td style="font-weight: bold; width: 5%;">: </td>
                <td style="text-align: right;font-weight: bold;  width: 10%;">
                    <span id="total_weight_detail_<?php echo CHtml::value($detail, 'product.product_category_id'); ?>">
                        <?php echo CHtml::encode(
                            $classify->getTotalPurchaseDetailWeight(CHtml::value($detail, 'product.product_category_id'))
                        ); ?>
                    </span>
                </td>
            </tr>
        <?php endif; ?>

        <?php $productCategoryId = CHtml::value($detail, 'product.product_category_id'); ?>
    <?php endforeach; ?>

    <tr style="background-color: azure">
        <td style="font-weight: bold; text-align: right">Total</td>
        <td style="font-weight: bold">Waste</td>
        <td style="font-weight: bold">: </td>
        <td style="font-weight: bold; text-align: right">
            <span id="total_waste">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'totalWeightDetailWaste'))); ?>
            </span>
        </td>
    </tr>

    <tr style="background-color: #60C4FF">
        <td style="font-weight: bold; text-align: right;">Total</td>
        <td style="font-weight: bold;"></td>
        <td style="font-weight: bold">: </td>
        <td style="font-weight: bold; text-align: right">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'grandTotal'))); ?>
            </span>
        </td>
    </tr>


    <tr style="background-color: #60C4FF">
        <td style="font-weight: bold; text-align: right;">Berat Karung</td>
        <td style="font-weight: bold;"></td>
        <td style="font-weight: bold">: </td>
        <td style="font-weight: bold; text-align: right">

            <?php echo CHtml::activeTextField($classify->header, "weight_sack", array('size' => 5, 'maxLength' => 20, 'style' => 'text-align:right')); ?>
            <?php echo CHtml::error($classify->header, 'weight'); ?>
        </td>
    </tr>

    <tr style="background-color: #60C4FF">
        <td style="font-weight: bold; text-align: right;">Total Penerimaan</td>
        <td style="font-weight: bold;"></td>
        <td style="font-weight: bold">: </td>
        <td style="font-weight: bold; text-align: right">
            <span id="total_receive">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($classify, 'totalReceive'))); ?>
            </span>
        </td>
    </tr>
</table>