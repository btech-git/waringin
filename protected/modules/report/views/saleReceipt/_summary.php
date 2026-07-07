<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 20% }
    .width1-2 { width: 20% }
    .width1-3 { width: 20% }

	.width2-1 { width: 20% }
	.width2-2 { width: 20% }
    .width2-3 { width: 20% }
    .width2-4 { width: 20% }
    .width2-5 { width: 20% }
    .width2-5 { width: 20% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Tanda Terima Penjualan</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">SRCP #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Jatuh Tempo</th>
        <th class="width1-4">Customer</th>
        <th class="width1-4">Catatan</th>
    </tr>
    <tr id="header2">
        <td colspan="5">
            <table>
                <tr>
                    <th class="width2-1">Invoice #</th>
                    <th class="width2-2">Tanggal Invoice</th>
                    <th class="width2-3">Jatuh Tempo</th>
                    <th class="width2-4">Jumlah</th>
                    <th class="width2-5">Memo</th>
                    <th class="width2-5">Total</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($saleReceiptSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: center"><?php echo CHtml::encode($header->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->due_date))); ?></td>
            <td class="width1-3" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-4" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="7">
                <table>
                    <?php foreach ($header->saleReceiptDetails as $detail): ?>
                        <tr>
                            <td class="width1-1" style="text-align: center"><?php echo CHtml::encode($detail->saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT)); ?></td>
                            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($detail->saleInvoice->date))); ?></td>
                            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($detail->saleInvoice->due_date))); ?></td>
                            <td class="width2-3" style="text-align: center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleInvoice.quantity'))); ?></td>
                            <td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'memo'))); ?></td>
                            <td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleInvoice.total'))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
   <tr>
        <td class="width2-4" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="4">TOTAL PENJUALAN</td>
        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportTotal($saleReceiptSummary->dataProvider)))); ?></td>
    </tr>
</table>