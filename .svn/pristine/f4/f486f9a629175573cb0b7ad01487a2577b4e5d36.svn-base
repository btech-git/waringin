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
    <div style="font-size: larger">Laporan Pelunasan Penjualan Barang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Pembayaran #</th>
        <th class="width1-2">Tanggal Pembayaran</th>
        <th class="width1-3">Catatan</th>
        <th class="width1-4">Tanda Terima Penjualan #</th>
        <th class="width1-4">Tanggal Penerimaan</th>
        <th class="width1-4">Mengetahui</th>
    </tr>
    <tr id="header2">
        <td colspan="5">
            <table>
                <tr>
                    <th class="width2-1">Nama Akun</th>
                    <th class="width2-2">Jenis Bayar</th>
                    <th class="width2-3">Jumlah Bayar</th>
                    <th class="width2-5">Memo</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($salePaymentSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: center"><?php echo CHtml::encode($header->getCodeNumber(SalePaymentHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-4" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
            <td class="width1-1" style="text-align: center"><?php echo CHtml::encode($header->saleReceiptHeader->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->saleReceiptheader->due))); ?></td>
            <td class="width1-3" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'employee.name')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="7">
                <table>
                    <?php foreach ($header->salePaymentDetails as $detail): ?>
                        <tr>
                            <td class="width1-3" style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'account.name')); ?></td>
                            <td class="width1-3" style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'paymentType.name')); ?></td>
                            <td class="width2-3" style="text-align: center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'amount'))); ?></td>
                        </tr>>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="5" style="border-top: 1px solid; font-weight: bold; text-align: right">Total Receipt</td>
                        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->saleReceiptHeader->grand_total)); ?></td>
                        <td colspan="5" style="border-top: 1px solid; font-weight: bold; text-align: right">Total Pembayaran</td>
                        <td class="width2-7" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalAmount)); ?></td>
                        <td colspan="5" style="border-top: 1px solid; font-weight: bold; text-align: right">Sisa Pembayaran</td>
                        <td class="width2-7" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->remaining)); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
   <tr>
        <td class="width2-4" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="4">TOTAL PENJUALAN</td>
        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotal($salePaymentSummary->dataProvider)))); ?></td>
    </tr>
</table>