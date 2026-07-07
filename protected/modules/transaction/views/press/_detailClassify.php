<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center;">Jenis Bale</th>
        <th style="text-align: center;">Berat</th>
        <th style="text-align: center;">Satuan</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>
    <?php $lastId = ''; ?>
    <?php foreach ($press->detailClassifies as $i => $detail): ?>
        <tr style="background-color: azure">
            <!--jenis bale-->
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]classify_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.name')); ?>
            </td>

            <!--weight-->
            <td style="text-align: center;">
                <?php
                echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxLength' => 12,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $press->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_weight_classify").html(data.totalWeightClassify);
						}',
                    )),
                ));
                ?>
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>

            <td style="text-align: center;"><!--satuan-->
                <?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.unit.name')); ?>
            </td>

            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetailClassify', array('id' => $press->header->id, 'index' => $i)),
                            'update' => '#detail_classify_div',
                        )),
                    ));
                    ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL, ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL)); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td style="text-align:right">
            Total Berat
        </td>
        <td style="text-align: center;">
            <span id="total_weight_classify">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($press, 'totalWeightClassify'))); ?>
            </span>
        </td>
        <td></td>
        <td></td>
    </tr>
</table>

