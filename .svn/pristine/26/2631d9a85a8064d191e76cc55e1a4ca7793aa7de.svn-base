<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 20% }
	.width1-4 { width: 20% }
	.width1-4 { width: 20% }

	.width2-1 { width: 40% }
	.width2-2 { width: 15% }
	.width2-3 { width: 15% }
	.width2-4 { width: 15% }
	.width2-5 { width: 10% }
    .width2-6 { width: 5% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Bon Pengiriman Bahan Baku</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">PMA #</th>
        <th class="width1-2">Tanggal Pengiriman</th>
        <th class="width1-3">Catatan</th>
        <th class="width1-4">REQ #</th>
        <th class="width1-5">Tanggal Permintaan</th>
    </tr>

    <tr id="header2">
        <td colspan="5">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Qty Permintaan<th>
                    <th class="width2-3">Belum Kirim<th>
                    <th class="width2-4">Qty Kirim</th>
                    <th class="width2-5">Berat</th>
                    <th class="width2-6">Satuan</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php
    $grandTotal = 0;
    ?>
    <?php foreach ($productionMaterialSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1" style="text-align: center"><?php echo CHtml::encode($header->getCodeNumber(ProductionMaterialHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
            <td class="width1-4" style="text-align: center"><?php echo CHtml::encode($header->productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)); ?></td>
            <td class="width1-5" style="text-align: center"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->productionRequestHeader->date_request))); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="5">
                <table>
                    <?php
                    $subTotal = 0;
                    ?>
                    <?php foreach ($header->productionMaterialDetails as $detail): ?>
                        <tr>
                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'productionRequestDetail.product.name')); ?></td>
                            <td class="width2-2" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'productionRequestDetail.quantity'))); ?></td>
                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'productionRequestQuantityRemaining'))); ?></td>
                            <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?></td>
                            <td class="width2-6" style="text-align: right"><?php echo CHtml::encode(CHtml::value($detail, 'productionRequestDetail.product.unit.name')); ?></td>
                        </tr>
                        <?php $subTotal += $detail->quantity; ?>
                    <?php endforeach; ?>
                </table>
            </td>
        </tr>
    <?php $grandTotal += $subTotal; ?>
    <?php endforeach; ?>
    <tr>
            <td class="width2-2" style="border-top: 1px solid; text-align: center; font-weight: bold; font-size: small" colspan="3">TOTAL</td>
            <th class="width2-3" style="border-top: 1px solid; text-align: left; font-weight: bold; font-size: small"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></th>
            <td class="width2-3" style="border-top: 1px solid; text-align: center; font-weight: bold; font-size: small"></td>
        </tr>
</table>