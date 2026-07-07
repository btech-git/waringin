<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 15% }
	.width1-5 { width: 20% }
	.width1-6 { width: 20% }

	.width2-1 { width: 10% }
	.width2-2 { width: 10%; text-align:center; }
	.width2-3 { width: 10%; text-align:center; }
	.width2-4 { width: 10% }
	.width2-5 { width: 10% }
	.width2-6 { width: 10% }
	.width2-7 { width: 10% }
	.width2-8 { width: 10% }
	.width2-9 { width: 10% }
	.width2-10 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Penerimaan Barang</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Penerimaan #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">PO #</th>
        <th class="width1-4">Tanggal PO</th>
        <th class="width1-5">Supplier</th>
        <th class="width1-6">Catatan</th>
    </tr>
    <tr id="header2">
        <td colspan="6">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Quantity Terima</th>
                    <th class="width2-3">Satuan</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($receiveSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode($header->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_ITEM)); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->purchaseHeader->date))); ?></td>
            <td class="width1-5" style="text-align: center"><?php echo CHtml::encode(CHtml::value($header, 'purchaseHeader.supplier.company')); ?></td>
            <td class="width1-6" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="6">
                <table>
                    <?php foreach ($header->receiveDetailItems as $i => $detail): ?>
                        <tr>
                            <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.product_name')); ?></td>
                            <td class="width2-2"  style="text-align: right">
                                <?php
                                //echo (isset($detail->receiveHeader->purchaseHeader) && isset($detail->receiveHeader->purchaseHeader->purchaseDetails[$i]))
//								? CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail->receiveHeader->purchaseHeader->purchaseDetails[$i], 'weight')))
//								: 'No Reference'; 
                                ?>
                                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
                            </td>
                            <td class="width2-3"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.unit.name')); ?></td>
                        </tr>
                    <?php endforeach; ?>	
                    <tr>
                        <td class="width2-1"style="border-top: 1px solid; font-weight: bold; text-align: right">Total </td>
                        <td class="width2-2" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $header->totalItem)); ?></td>
                        <td class="width2-3"style="border-top: 1px solid; font-weight: bold; text-align: right"></td>
                    </tr>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr id="header2">
        <td colspan="6" style="border-bottom: 0px solid;">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: right;">TOTAL PENERIMAAN</th>
                    <th class="width2-2" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotal($receiveSummary->dataProvider)))); ?></th>
                    <th class="width2-3"></th>
                </tr>
            </table>
        </td>
    </tr>
</table>