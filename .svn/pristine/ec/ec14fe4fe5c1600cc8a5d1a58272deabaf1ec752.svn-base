<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 20% }
	.width1-4 { width: 40% }

	.width2-1 { width: 10%; text-align:center; }
	.width2-2 { width: 10%; text-align:center; }
	.width2-3 { width: 10%; text-align:center; }
	.width2-4 { width: 10%; text-align:center; }
	.width2-5 { width: 10%; text-align:center; }
	.width2-6 { width: 10%; text-align:center; }
	.width2-7 { width: 10%; text-align:center; }
	.width2-8 { width: 10%; text-align:center; }
	.width2-9 { width: 10%; text-align:center; }
	.width2-10 { width: 10%; text-align:center; }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Sortir Barang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Sortir #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Receive #</th>
        <th class="width1-4">Tanggal Penerimaan</th>
        <th class="width1-5"></th>
        <th class="width1-6">Catatan</th>
    </tr>
    <tr class="header2">
        <td colspan="6">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Kategori</th>
                    <th class="width2-3">Jumlah</th>
                </tr>
            </table>
        </td>
    </tr>

    <tr class="header2">
        <td colspan="6" style="border-bottom: 2px solid;">
            <table>
                <tr>
                    <th class="width2-1">Kategori</th>
                    <th class="width2-2">Berat Label</th>
                    <th class="width2-3">Berat Air</th>
                    <th class="width2-4">Berat PVC</th>
                    <th class="width2-5">Berat Botol</th>
                    <th class="width2-6">Berat Karung</th>
                    <th class="width2-7">Berat Lainnya</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($classifySummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(ClassifyHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode($header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT)); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->receiveHeader->date))); ?></td>
            <td class="width1-5" style="text-align: center"></td>
            <td class="width1-6" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="6">
                <table>
                    <?php foreach ($header->classifyDetails as $detail): ?>
                        <tr>
                            <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?></td>
                            <td class="width2-2"><?php echo CHtml::encode(CHtml::value($detail, 'product.productCategory.name')); ?></td>
                            <td class="width2-3"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight'))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </td>
        </tr>
        <tr class="items2">
            <td colspan="6">
                <table>
                    <?php foreach ($header->classifyWastes as $detail): ?>
                        <tr>
                            <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'productCategory.name')); ?></td>
                            <td class="width2-2"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_label'))); ?></td>
                            <td class="width2-3"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_water'))); ?></td>
                            <td class="width2-4"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_pvc'))); ?></td>
                            <td class="width2-5"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_bottle'))); ?></td>
                            <td class="width2-6"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_sack'))); ?></td>
                            <td class="width2-7"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_others'))); ?></td>

                        </tr>
                    <?php endforeach; ?>

                </table>
            </td>
        </tr>
    <?php endforeach; ?>

</table>