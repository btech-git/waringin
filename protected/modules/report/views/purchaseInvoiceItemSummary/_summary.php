<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 10% }
	.width1-4 { width: 15% }
	.width1-5 { width: 15% }
	.width1-6 { width: 15% }
	.width1-7 { width: 8% }
	.width1-8 { width: 7% }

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
        <th class="width1-1" style="border-bottom: 2px solid;">Faktur Pembelian #</th>
        <th class="width1-2" style="border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-3" style="border-bottom: 2px solid;">Jatuh Tempo</th>
        <th class="width1-4" style="border-bottom: 2px solid;">Receive #</th>
        <th class="width1-5" style="border-bottom: 2px solid;">Tanggal Receive</th>
        <th class="width1-7" style="border-bottom: 2px solid;">Total</th>
        <th class="width1-8" style="border-bottom: 2px solid;">DP 1</th>
        <th class="width1-6" style="border-bottom: 2px solid;">Catatan</th>
    </tr>


    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: left;"><?php echo CHtml::encode($header->getCodeNumber(PurchaseInvoiceItem::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->due_date))); ?></td>
            <td class="width1-4" style="text-align: center;"><?php echo CHtml::encode($header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM)); ?></td>
            <td class="width1-5" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->receiveHeader->date))); ?></td>	
            <td class="width1-6" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalInvoice)); ?></td>
            <td class="width1-6" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->downpayment_1)); ?></td>
            <td class="width1-6" style="text-align: left;"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>


    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="5">TOTAL FAKTUR PEMBELIAN</td>
        <td class="width1-2" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', ceil($this->reportGrandTotal($purchaseInvoiceSummary->dataProvider)))); ?></td>
        <td class="width1-7" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="2"></td>
    </tr>
</table>