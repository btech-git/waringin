<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 10% }
	.width1-2 { width: 20% }
	.width1-3 { width: 20% }
    .width1-4 { width: 20% }
    .width1-5 { width: 20% }
    .width1-6 { width: 10% }

	.width2-1 { width: 20% }
	.width2-2 { width: 20% }
    .width2-3 { width: 20% }
    .width2-4 { width: 20% }
    .width2-5 { width: 20% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Faktur Penjualan Barang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Faktur Penjualan #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Jatuh Tempo</th>
        <th class="width1-4">Pengiriman #</th>
        <th class="width1-5">Tanggal Pengiriman</th>
        <th class="width1-6">Catatan</th>
    </tr>
    <tr id="header2">
        <td colspan="6">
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
    <?php foreach ($saleInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(SaleInvoice::CN_CONSTANT_PRODUCT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->due_date))); ?></td>
            <td class="width1-4"><?php echo CHtml::encode($header->deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT_PRODUCT)); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->deliveryHeader->due_date))); ?></td>
            <td class="width1-6" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="5">
                <table>
                    <?php foreach ($header->deliveryHeaders->deliveryDetails as $detail): ?>
                        <tr>
                            <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.name')); ?></td>
                            <td class="width2-2" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight'))); ?></td>
                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleDetail.unit_price'))); ?></td>
                            <td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleDetail.total'))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="5" style="border-top: 1px solid; font-weight: bold; text-align: right">Sub Total</td>
                        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->subTotal)); ?></td>
                        <td colspan="5" style="border-top: 1px solid; font-weight: bold; text-align: right">Discount</td>
                        <td class="width2-7" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->discount)); ?></td>
                        <td colspan="5" style="border-top: 1px solid; font-weight: bold; text-align: right">Grand Total</td>
                        <td class="width2-7" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->grandTotal)); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td class="width2-4" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="5">TOTAL FAKTUR PENJUALAN</td>
        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotal($saleInvoiceSummary->dataProvider)))); ?></td>
    </tr>
</table>