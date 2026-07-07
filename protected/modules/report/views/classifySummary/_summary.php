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
        <th class="width1-1" style="border-bottom: 2px solid;">Sortir #</th>
        <th class="width1-2" style="border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-3" style="border-bottom: 2px solid;">Receive #</th>
        <th class="width1-4" style="border-bottom: 2px solid;">Tanggal Penerimaan</th>
        <th class="width1-5" style="border-bottom: 2px solid;"></th>
        <th class="width1-6" style="border-bottom: 2px solid;">Catatan</th>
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
    <?php endforeach; ?>
</table>