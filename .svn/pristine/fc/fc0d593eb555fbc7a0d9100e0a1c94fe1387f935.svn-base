<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 20% }
	.width1-4 { width: 15% }
	.width1-5 { width: 20% }
	.width1-6 { width: 15% }

	.width2-1 { width: 10% }
	.width2-2 { width: 10% }
	.width2-3 { width: 10% }
	.width2-4 { width: 10% }
	.width2-5 { width: 10% }
	.width2-6 { width: 5%; text-align:right; }
	.width2-7 { width: 10% }
	.width2-8 { width: 10% }
	.width2-9 { width: 10% }
	.width2-10 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Faktur Pembelian Barang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Faktur Pembelian #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Jatuh Tempo</th>
        <th class="width1-4">Receive #</th>
        <th class="width1-5">Tanggal Receive</th>
        <th class="width1-6">Catatan</th>
    </tr>
    <tr id="header2">
        <td colspan="6">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Satuan</th>
                    <th class="width2-3">Jumlah</th>
                    <th class="width2-6">&nbsp;</th>
                    <th class="width2-4">Harga Satuan</th>
                    <th class="width2-6">&nbsp;</th>
                    <th class="width2-5">Total</th>
                </tr>
            </table>
        </td>
    </tr>

    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: left;"><?php echo CHtml::encode($header->getCodeNumber(PurchaseInvoiceItem::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->due_date))); ?></td>
            <td class="width1-4" style="text-align: center;"><?php echo CHtml::encode($header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM)); ?></td>
            <td class="width1-5" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->receiveHeader->date))); ?></td>	
            <td class="width1-6" style="text-align: left;"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="6">
                <table>
                    <?php foreach ($header->receiveHeader->receiveDetailItems as $detail): ?>
                        <tr>
                            <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.product_name')); ?></td>
                            <td class="width2-2"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.unit.name')); ?></td>
                            <td class="width2-3" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-6">Rp</th>
                            <td class="width2-4" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'purchaseDetailItem.unit_price'))); ?></td>
                            <td class="width2-6">Rp</th>
                            <td class="width2-5" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td style="border-top: 1px solid; font-weight: bold; text-align: right" colspan="5">Total</td>
                        <td style="border-top: 1px solid; font-weight: bold; text-align: right">Rp</td>
                        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalInvoice)); ?></td>
                    </tr>
                    <tr>
                        <td style="border-top: 0px solid; font-weight: bold; text-align: right" colspan="5">DP 1</td>
                        <td style="border-top: 0px solid; font-weight: bold; text-align: right">Rp</td>
                        <td class="width2-5" style="border-top: 0px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->downpayment_1)); ?></td>
                    </tr>
                </table>
            </td>
        </tr>

    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="5">TOTAL FAKTUR PEMBELIAN</td>
        <td class="width1-2" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotal($purchaseInvoiceSummary->dataProvider)))); ?></td>
    </tr>
</table>