<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 15% }
	.width1-5 { width: 20% }
	.width1-6 { width: 20% }

	.width2-1 { width: 20% }
	.width2-2 { width: 20%;}
	.width2-3 { width: 20%;}
	.width2-4 { width: 20% }
	.width2-5 { width: 20% }
	.width2-6 { width: 20% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Pengiriman Barang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Pengiriman #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Penjualan #</th>
        <th class="width1-4">Tanggal Penjualan</th>
        <th class="width1-5">Customer</th>
        <th class="width1-6">Catatan</th>
    </tr>
    <tr id="header2">
        <td colspan="8">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Quantity Order</th>
                    <th class="width2-3">Belum Kirim</th>
                    <th class="width2-4">Quantity Kirim</th>
                    <th class="width2-5">Berat</th>
                    <th class="width2-6">Total</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php
    $grandTotal = 0;
    ?>
    <?php foreach ($deliverySummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: center"><?php echo CHtml::encode($header->getCodeNumber(DeliveryHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3" style="text-align: center"><?php echo CHtml::encode($header->saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT)); ?></td>
            <td class="width1-4" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->saleHeader->date))); ?></td>
            <td class="width1-5" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'saleHeader.customer.company')); ?></td>
            <td class="width1-6" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="7">
                <table>
                    <?php
                    $subTotal = 0;
                    ?>
                    <?php foreach ($header->deliveryDetails as $detail): ?>
                        <tr>
                            <td class="width2-1" style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.name')); ?></td>
                            <td class="width2-2" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleDetail.quantity'))); ?></td>
                            <td class="width2-3" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleQuantityRemaining'))); ?></td>
                            <td class="width2-4" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-5" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight'))); ?></td>
                    
                            <td class="width2-7" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?></td>
                        </tr>
                        <?php $subTotal += $detail->quantity; ?>
                    <?php endforeach; ?>
             <!--       <tr>
                        <td colspan="5" style="border-top: 1px solid; font-weight: bold; text-align: right;">Total</td>
                        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $detail->subSaleQuantityRemaining)); ?></td>
                    </tr> -->
                </table>
            </td>
        </tr>
        <?php $grandTotal += $subTotal; ?>
    <?php endforeach; ?>
    <tr id="header2">
        <td colspan="8" style="border-bottom: 0px solid;">
            <table>
                <tr>
                    <th class="width2-6" style="text-align: center;"></th>
                    <th class="width2-6" style="text-align: center;"></th>
                    <th class="width2-6" style="text-align: center;">TOTAL PENGIRIMAN BARANG</th>
                    <th class="width2-4" style="text-align: center; font-weight: bold; font-size: small"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></th>
                    <th class="width2-6" style="text-align: center;"></th>
                    <th class="width2-7" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotal($deliverySummary->dataProvider)))); ?> </th>
                </tr>
            </table>
        </td>
    </tr>
</table>