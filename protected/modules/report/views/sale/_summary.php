<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 20% }

	.width2-1 { width: 10% }
	.width2-2 { width: 20% }
    .width2-3 { width: 20% }
    .width2-4 { width: 20% }
    .width2-5 { width: 20% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Penjualan Barang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Penjualan #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Customer</th>
        <th class="width1-4">Catatan</th>
    </tr>
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Berat</th>
                    <th class="width2-3">Quantity</th>
                    <th class="width2-4">Harga Satuan</th>
                    <th class="width2-5">Total</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($saleSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: center"><?php echo CHtml::encode($header->getCodeNumber(SaleHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-4" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="5">
                <table>
                    <?php foreach ($header->saleDetails as $detail): ?>
                        <tr>
                            <td class="width2-1" style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'item.name')); ?></td>
                            <td class="width2-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight'))); ?></td>
                            <td class="width2-3" style="text-align: center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-4" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?></td>
                            <td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="5" style="border-top: 1px solid; font-weight: bold; text-align: right">Sub Total</td>
                        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->subTotal)); ?></td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-weight: bold; text-align: right">Discount</td>
                        <td class="width2-5" style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->discount)); ?></td>
                    </tr>
                    <tr>
                        <td colspan="5" style="font-weight: bold; text-align: right">Grand Total</td>
                        <td class="width2-5" style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->grandTotal)); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
   <tr>
        <td class="width2-4" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="3">TOTAL PENJUALAN</td>
        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotal($saleSummary->dataProvider)))); ?></td>
    </tr>
</table>