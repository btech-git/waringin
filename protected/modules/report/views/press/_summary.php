<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 15% }
	.width1-3 { width: 20% }
	.width1-4 { width: 15% }
	.width1-5 { width: 15% }
	.width1-6 { width: 15% }

	.width2-1 { width: 20% }
	.width2-2 { width: 20% }
	.width2-3 { width: 20% }
	.width2-4 { width: 15% }
	.width2-5 { width: 15% }
	.width2-6 { width: 20% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Barang Press</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Penjualan #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Sortir #</th>
        <th class="width1-4">Tanggal Sortir</th>
        <th class="width1-5">Supplier</th>
        <th class="width1-6">Catatan</th>
    </tr>

    <tr id="header2">
        <td colspan="6">
            <table>
                <tr>
                    <th class="width2-1">Jenis Bale</th>
                    <th class="width2-2">Berat Sortir</th>
                    <th class="width2-3">Jumlah Bale</th>
                    <th class="width2-4">Berat Bale</th>
                    <th class="width2-5">Satuan</th>
                    <th class="width2-6">Memo</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($pressSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(PressHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode($header->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->classifyHeader->date))); ?></td>
            <td class="width1-5" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'classifyHeader.receiveHeader.purchaseHeader.supplier.name')); ?></td>
            <td class="width1-6" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="6">
                <table>
                    <?php foreach ($header->pressDetailProducts as $detail): ?>
                        <tr>
                            <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.name')); ?></td>
                            <td class="width2-2" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'classifyDetail.weight'))); ?></td>
                            <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?></td>
                            <td class="width2-5"><?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.unit.name')); ?></td>
                            <td class="width2-6"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td style="border-top: 1px solid; font-weight: bold; text-align: right" colspan="2">Total Berat</td>
                        <td class="width2-4" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalQuantity)); ?></td>
                        <td class="width2-5" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalWeight)); ?></td>
                        <td style="border-top: 1px solid; font-weight: bold; text-align: right" colspan="2"></td>
                    </tr>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
</table>