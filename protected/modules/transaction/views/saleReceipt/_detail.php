<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Invoice #</th>
        <th style="text-align: center; width: 15%">Tanggal</th>
        <th style="text-align: center; width: 15%">Jatuh Tempo</th>
        <th style="text-align: center; width: 15%">Jumlah</th>
        <th style="text-align: center">Memo</th>
        <th style="width: 5%"></th>
    </tr>
    <?php foreach ($saleReceipt->details as $i => $detail): ?>

        <?php $detailSaleInvoice = $detail->saleInvoice(array('scopes' => 'resetScope')); ?>

        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]sale_invoice_id"); ?>
                <?php echo CHtml::link(CHtml::encode($detailSaleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT)), array('/accounting/saleInvoice/view', 'id' => $detailSaleInvoice->id)); ?>
            </td>
            <td>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($detailSaleInvoice, 'date')))); ?>
            </td>

            <td>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($detailSaleInvoice, 'due_date')))); ?>
            </td>

            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail->saleInvoice, 'totalSale'))); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::activeTextField($detail, "[$i]memo", array('size' => 50, 'maxlength' => 60)); ?>
                <?php echo CHtml::error($detail, 'memo'); ?>
            </td>
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $saleReceipt->header->id, 'index' => $i)),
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
        <td colspan="3" style="font-weight: bold; text-align: right">TOTAL</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleReceipt->total)); ?></td>
        <td colspan="2"></td>
    </tr>
</table>
