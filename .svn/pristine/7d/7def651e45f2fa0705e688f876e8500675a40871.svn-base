<?php
Yii::app()->clientScript->registerScript('memo', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
	.hcolumn1 { width: 50% }
	.hcolumn2 { width: 50% }

	.hcolumn1header { width: 35% }
	.hcolumn1value { width: 65% }
	.hcolumn2header { width: 35% }
	.hcolumn2value { width: 65% }

	.sig1 { width: 50% }
	.sig2 { width: 50% }
');
?>

<div id="memoheader">
    <div style="font-size: larger">PT. Waringin Plastindo Jaya</div>
    <div style="font-size: 2.5em"> Tanda Terima Penjualan</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanda Terima #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($saleReceipt->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleReceipt, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Jatuh Tempo</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleReceipt, 'due_date')))); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">No Customer</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($customer, 'code')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Customer</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($customer, 'company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Alamat</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($customer, 'address')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Kota</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($customer, 'city')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Telpon</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($customer, 'phone')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Fax</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($customer, 'fax')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
<br/>
<table class="memo">
    <tr id="theader">
        <th style="width: 20%">Faktur Penjualan #</th>
        <th style="width: 20%">Tanggal</th>
        <th style="width: 20%">Jumlah</th>
        <th>Memo</th>
    </tr>
    <?php foreach ($saleReceiptDetails as $i => $detail): ?>
        <tr class="titems">
            <td style=""><?php echo CHtml::encode($detail->saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT)); ?></td>
            <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($detail, 'saleInvoice.date')))); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleInvoice.totalSale'))); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
        </tr>
    <?php endforeach; ?>
    <?php isset($i) ? $i : $i = 0; ?>
    <?php for ($j = 4, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
    <tr>
        <td style="border-top: 2px solid;text-align: right; font-weight: bold" colspan="2">Total</td>
        <td style="border-top: 2px solid;text-align: right; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleReceipt, 'totalDetail')))); ?></td>
        <td style="border-top: 2px solid"></td>
    </tr>
</table>

<div>Catatan : <?php echo CHtml::encode(CHtml::value($saleReceipt, 'note')); ?></div>

<br />

<div style="text-transform: capitalize">
    Terbilang:
    <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($saleReceipt, 'totalDetail')))); ?>
    rupiah
</div>
<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Diterima Oleh,</div>
        </div>
        <div class="divtablecell sig2">
            <div>Diserahkan Oleh,</div>
        </div>
    </div>
</div>