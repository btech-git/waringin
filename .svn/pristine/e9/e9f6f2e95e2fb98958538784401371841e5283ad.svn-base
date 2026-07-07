<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 10% }
	.width1-2 { width: 10% }
	.width1-3 { width: 10% }
    .width1-4 { width: 15% }
    .width1-5 { width: 15% }
    .width1-6 { width: 10% }
    .width1-7 { width: 10% }
    .width1-8 { width: 10% }
    .width1-9 { width: 15% }



');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Hutang Pembelian Bahan</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="border-bottom: 2px solid;">Invoice #</th>
        <th class="width1-2" style="border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-3" style="border-bottom: 2px solid;">Jatuh Tempo</th>
        <th class="width1-4" style="border-bottom: 2px solid;">Supplier</th>
        <th class="width1-5" style="border-bottom: 2px solid;">Harga Sortir</th>
        <th class="width1-6" style="border-bottom: 2px solid;">Biaya Lain</th>
        <th class="width1-7" style="border-bottom: 2px solid;">DP 1</th>
        <th class="width1-8" style="border-bottom: 2px solid;">DP 2</th>
        <th class="width1-9" style="border-bottom: 2px solid;">Grand Total</th>
    </tr>
    
    <?php foreach ($purchasePaySummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: left"><?php echo CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: left"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3" style="text-align: left"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->due_date))); ?></td>
            <td class="width1-4" style="text-align: left"><?php echo CHtml::encode(CHtml::value($header, 'classifyHeader.receiveHeader.purchaseHeader.supplier.name')); ?></td>
            <td class="width1-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'sub_total'))); ?></td>
            <td class="width1-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'miscellaneous_fee'))); ?></td>
            <td class="width1-7" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_1'))); ?></td>
            <td class="width1-8" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_2'))); ?></td>
            <td class="width1-9" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grand_total'))); ?></td>
        </tr>
    <?php endforeach; ?>
</table>