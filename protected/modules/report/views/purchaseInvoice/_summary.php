<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 20% }
	.width1-4 { width: 20% }
	.width1-5 { width: 20% }

	.width2-1 { width: 10% }
	.width2-2 { width: 10% }
	.width2-3 { width: 10% }
	.width2-4 { width: 10% }
	.width2-5 { width: 10% }
	.width2-6 { width: 5%; text-align:right; }
	.width2-7 { width: 10% }
	.width2-8 { width: 10% }
	.width2-9 { width: 10% }
	.width2-10 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Laporan Faktur Pembelian Bahan</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <td colspan="10">
            <table>
                <tr>
                    <th class="width1-1">Faktur Pembelian #</th>
                    <th class="width1-2">Tanggal</th>
                    <th class="width1-3">Catatan</th>
                    <th class="width1-4">Sortir #</th>
                    <th class="width1-5">Tanggal Sortir</th>
                </tr>
            </table>
        </td>

    </tr>
    <tr id="header2">
        <td colspan="10">
            <table>
                <tr>
                    <th class="width2-1">Nama Barang</th>
                    <th class="width2-2">Kategori</th>
                    <th class="width2-3">Jumlah</th>
                    <th class="width2-6">&nbsp;</th>
                    <th class="width2-4">Harga Satuan</th>
                    <th class="width2-6">&nbsp;</th>
                    <th class="width2-5">Total</th>
                </tr>
            </table>
        </td>
    </tr>

    <tr id="header2">
        <td colspan="10">
            <table>
                <tr>
                    <th class="width2-1">Kategori</th>
                    <th class="width2-2">Berat Label</th>
                    <th class="width2-3">Berat Air</th>
                    <th class="width2-4">Berat PVC</th>
                    <th class="width2-5">Berat Botol</th>
                    <th class="width2-6">Berat Karung</th>
                    <th class="width2-7">Berat Lainnya</th>
                    <th class="width2-8">Total Berat</th>
                    <th class="width2-9">Harga Satuan</th>
                    <th class="width2-10">Total Harga</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td colspan="10">
                <table>
                    <tr>
                        <td class="width1-1" style="text-align: center;"><?php echo CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
                        <td class="width1-2" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->date))); ?></td>
                        <td class="width1-3" style="text-align: right"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
                        <td class="width1-4" style="text-align: center;"><?php echo CHtml::encode($header->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)); ?></td>
                        <td class="width1-5" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($header->classifyHeader->date))); ?></td>
                    </tr>
                </table>
            </td>

        </tr>
        <tr class="items2">
            <td colspan="10">
                <table>
                    <?php foreach ($header->purchaseInvoiceDetails as $detail): ?>
                        <tr>
                            <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.name')); ?></td>
                            <td class="width2-2"><?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.productCategory.name')); ?></td>
                            <td class="width2-3" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'classifyDetail.weight'))); ?></td>
                            <td class="width2-6">Rp</th>
                            <td class="width2-4" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?></td>
                            <td class="width2-6">Rp</th>
                            <td class="width2-5" style="text-align: right;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'classifyDetail.total'))); ?></td>
                        </tr>
                    <?php endforeach; ?>

                </table>
            </td>
        </tr>
        <tr class="items2">
            <td colspan="10">
                <table>
                    <?php foreach ($header->classifyHeader->classifyWastes as $i => $detail): ?>
                        <tr>
                            <td class="width2-1"><?php echo CHtml::encode(CHtml::value($detail, 'productCategory.name')); ?></td>
                            <td class="width2-2" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_label'))); ?></td>
                            <td class="width2-3" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_water'))); ?></td>
                            <td class="width2-4" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_pvc'))); ?></td>
                            <td class="width2-5" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_bottle'))); ?></td>
                            <td class="width2-6" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_sack'))); ?></td>
                            <td class="width2-7" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight_others'))); ?></td>
                            <td class="width2-8" style="text-align: center;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'totalWeight'))); ?></td>

                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="8" style="border-top: 1px solid; font-weight: bold; text-align: right">Total Sortir</td>
                        <td class="width2-6" style="border-top: 1px solid;">Rp</th>
                        <td class="width2-7" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalClassify)); ?></td>
                    </tr>
    <!--					<tr>
                            <td colspan="10" style="border-top: 1px solid; font-weight: bold; text-align: right">Total Rusak</td>
                            <td class="width2-7" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php // echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $header->totalWaste));    ?></td>
                    </tr>-->
                    <tr>
                        <td colspan="8" style="border-top: 0px solid; font-weight: bold; text-align: right">Ongkos Kirim</td>
                        <td class="width2-6" style="border-top: 0px solid;">Rp</th>
                        <td class="width2-7" style="border-top: 0px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'classifyHeader.receiveHeader.purchaseHeader.delivery_cost'))); ?></td>
                    </tr>
                    <tr>
                        <td colspan="8" style="border-top: 0px solid; font-weight: bold; text-align: right">Biaya Lain-lain</td>
                        <td class="width2-6" style="border-top: 0px solid;">Rp</th>
                        <td class="width2-7" style="border-top: 0px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'classifyHeader.receiveHeader.purchaseHeader.other_cost'))); ?></td>
                    </tr>
                    <tr>
                        <td colspan="8" style="border-top: 0px solid; font-weight: bold; text-align: right">DP 1</td>
                        <td class="width2-6" style="border-top: 0px solid;">Rp</th>
                        <td class="width2-7" style="border-top: 0px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1'))); ?></td>
                    </tr>
                    <tr>
                        <td colspan="8" style="border-top: 0px solid; font-weight: bold; text-align: right">DP 2</td>
                        <td class="width2-6" style="border-top: 0px solid;">Rp</th>
                        <td class="width2-7" style="border-top: 0px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'downpayment_2'))); ?></td>
                    </tr>
                    <tr>
                        <td colspan="8" style="border-top: 1px solid; font-weight: bold; text-align: right">Grand Total</td>
                        <td class="width2-6" style="border-top: 1px solid;">Rp</th>
                        <td class="width2-7" style="border-top: 1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'grandTotal'))); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="border-top: 1px solid; text-align: right; font-weight: bold; font-size: small" colspan="9">TOTAL PEMBELIAN</td>
        <td class="width1-2" style="border-top: 1px solid; font-weight: bold; text-align: right" ><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', ceil($this->reportGrandTotal($purchaseInvoiceSummary->dataProvider)))); ?></td>
    </tr>
</table>