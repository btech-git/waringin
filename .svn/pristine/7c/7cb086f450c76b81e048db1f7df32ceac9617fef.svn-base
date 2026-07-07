<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 55% }

	.width2-1 { width: 30% }
	.width2-2 { width: 25% }
	.width2-3 { width: 15% }
	.width2-4 { width: 15% }
	.width2-5 { width: 15% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Bon Permintaan Bahan Baku</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">REQ #</th>
        <th class="width1-2">Tanggal Produksi</th>
        <th class="width1-3">Tanggal Permintaan</th>
        <th class="width1-4">Catatan</th>
    </tr>

    <tr id="header2">
        <td colspan="6">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Kategori<th>
                    <th class="width2-3">Jumlah</th>
                    <th class="width2-4">Berat</th>
                    <th class="width2-5">Satuan</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($productionRequestSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date_production))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date_request))); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>
                    <?php foreach ($header->productionRequestDetails as $detail): ?>
                        <tr>
                            <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?></td>
                            <td class="width2-2" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'product.productCategory.name')); ?></td>
                            <td class="width2-3" style="text-align: center"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'quantity'))); ?></td>
                            <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?></td>
                            <td class="width2-5" style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td style="border-top: 1px solid; font-weight: bold; text-align: right" colspan="2">Total</td>
                        <td class="width2-3" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalQuantity)); ?></td>
                        <td class="width2-4" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalWeight)); ?></td>
                        <td style="border-top: 1px solid; font-weight: bold; text-align: right" colspan="2"></td>
                    </tr>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="1">TOTAL</td>
        <td class="width1-2" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotalQuantity($productionRequestSummary->dataProvider)))); ?></td>
        <td class="width1-3" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotalWeight($productionRequestSummary->dataProvider)))); ?></td>
        <td class="width1-4" style="border-top: 1px solid;">&nbsp;</td>
    </tr>
</table>