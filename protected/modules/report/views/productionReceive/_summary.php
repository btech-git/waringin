<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 15% }
    .width1-5 { width: 20% }
    .width1-6 { width: 20% }

	.width2-1 { width: 30% }
	.width2-2 { width: 10% }
	.width2-3 { width: 10% }
	.width2-4 { width: 10% }
	.width2-5 { width: 40% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Bukti Penerimaan Barang Jadi</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">PRCV #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Tanggal Produksi</th>
        <th class="width1-4">REQ #</th>
        <th class="width1-5">Employee</th>
        <th class="width1-6">Catatan</th>
    </tr>

    <tr id="header2">
        <td colspan="6">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Satuan<th>
                    <th class="width2-3">Qty</th>
                    <th class="width2-4">Berat</th>
                    <th class="width2-5">Memo</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php
    $grandTotalQuantity = 0;
    $grandTotalWeight = 0;
    ?>
    <?php foreach ($productionReceiveSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(ProductionReceiveHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date_production))); ?></td>
            <td class="width1-4"><?php echo CHtml::encode($header->productionRequestHeader->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'employee.name')); ?></td>
            <td class="width1-6"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="6">
                <table>
                    <?php
                    $subTotalQuantity = 0;
                    $subTotalWeight = 0;
                    ?>
                    <?php foreach ($header->productionReceiveDetails as $detail): ?>
                        <tr>
                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'item.name')); ?></td>
                            <td class="width2-2" style="text-align: right"><?php echo CHtml::encode(CHtml::value($detail, 'item.unit.name')); ?></td>
                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?></td>
                            <td class="width2-5" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
                        </tr>
                        <?php $subTotalQuantity += $detail->quantity; ?>
                        <?php $subTotalWeight += $detail->weight; ?>
                    <?php endforeach; ?>
                </table>
            </td>
        </tr>
    <?php $grandTotalQuantity += $subTotalQuantity; ?>
    <?php $grandTotalWeight += $subTotalWeight; ?>
    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="border-top: 1px solid; text-align: center; font-weight: bold; font-size: small">TOTAL QTY</td>
        <th class="width1-2" style="border-top: 1px solid; text-align: center; font-weight: bold; font-size: small"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalQuantity)); ?></th>
        <td class="width1-3" style="border-top: 1px solid; text-align: center; font-weight: bold; font-size: small">TOTAL BERAT</td>
        <th class="width1-4" style="border-top: 1px solid; text-align: center; font-weight: bold; font-size: small"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalWeight)); ?></th>
        <th colspan="2" style="border-top: 1px solid">&nbsp;</th>
    </tr>
</table>