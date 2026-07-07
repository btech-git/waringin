<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 20% }
	.width1-4 { width: 15% }
	.width1-5 { width: 15% }
	.width1-6 { width: 10% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Faktur Pembelian Bahan</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="border-bottom: 2px solid;">Faktur Pembelian #</th>
        <th class="width1-2" style="border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-3" style="border-bottom: 2px solid;">Catatan</th>
        <th class="width1-4" style="border-bottom: 2px solid;">Sortir #</th>
        <th class="width1-5" style="border-bottom: 2px solid;">Tanggal Sortir</th>
        <th class="width1-6" style="border-bottom: 2px solid;">Grand Total</th>
    </tr>

    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: center;"><?php echo CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
            <td class="width1-4" style="text-align: center;"><?php echo CHtml::encode($header->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)); ?></td>
            <td class="width1-5" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->classifyHeader->date))); ?></td>
            <td class="width1-6" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'grandTotal'))); ?></td>
        </tr>

    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="5">TOTAL PEMBELIAN</td>
        <td class="width1-2" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', ceil($this->reportGrandTotal($purchaseInvoiceSummary->dataProvider)))); ?></td>
    </tr>
</table>