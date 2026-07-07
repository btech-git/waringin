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
    <div style="font-size: 2.5em">PELUNASAN PENJUALAN</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Pelunasan #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($salePayment->getCodeNumber(SalePaymentHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($salePayment, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanda Terima #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(($salePayment->saleReceiptHeader === null) ? '' : $salePayment->saleReceiptHeader->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Retur #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(($salePayment->saleReturnHeader === null) ? '' : $salePayment->saleReturnHeader->getCodeNumber(SaleReturnHeader::CN_CONSTANT)); ?></div>
                </div>

            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">No Customer</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($salePayment, 'saleReceiptHeader.customer.code')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Customer</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($salePayment, 'saleReceiptHeader.customer.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Alamat</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($salePayment, 'saleReceiptHeader.customer.address')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Kota</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($salePayment, 'saleReceiptHeader.customer.city')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Telpon</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($salePayment, 'saleReceiptHeader.customer.phone')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Fax</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($salePayment, 'saleReceiptHeader.customer.fax')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
        <th style="width: 20%">Nama Akun</th>
        <th style="width: 15%">Jenis Pembayaran</th>
        <th style="width: 15%">Jumlah</th>
        <th>Memo</th>
    </tr>
    <?php
    foreach ($salePayment->salePaymentDetails(array(
        'condition' => 'salePaymentDetails.is_inactive = 0'
    )) as $i => $detail):
        ?>
        <tr class="titems">
            <td style=""><?php echo CHtml::encode(CHtml::value($detail, 'account.name')); ?></td>
            <td style=""><?php echo CHtml::encode(CHtml::value($detail, 'paymentType.name')); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'amount'))); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
        </tr>

    <?php endforeach; ?>
    <tr>
        <td style="text-align: right;font-weight: bold; border-left: 1px solid;border-top: 2px solid;"  colspan="2">
            Total Tanda Terima
        </td>

        <td style="text-align: right; border-right: 1px solid;border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($salePayment, 'saleReceiptHeader.grand_total')))); ?>
        </td>
        <td style="border-top: 2px solid; border-left: 1px solid; border-right: 1px solid;">&nbsp;</td>

    </tr>
    <tr>
        <td style="text-align: right;font-weight: bold; border-left: 1px solid;border-top: 0px solid;"  colspan="2">
            Total Bayar
        </td>

        <td style="text-align: right; border-right: 1px solid;border-top: 0px solid;">
            -<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($salePayment, 'totalAmount')))); ?>
        </td>
        <td style="border-top: 0px solid; border-left: 1px solid; border-right: 1px solid;">&nbsp;</td>

    </tr>
    <tr>
        <td style="text-align: right;font-weight: bold; border-left: 1px solid;border-top: 0px solid;"  colspan="2">
            Sisa Pembayaran
        </td>

        <td style="text-align: right; border-right: 1px solid;border-top:0px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($salePayment, 'remaining')))); ?>
        </td>
        <td style=" border-left: 1px solid; border-right: 1px solid;">&nbsp;</td>

    </tr>

</table>

<br />
<div style="text-transform: capitalize">
    Terbilang:
    <?php echo CHtml::encode(NumberWord::numberName(CHtml::value($salePayment, 'totalAmount'))); ?>
    rupiah
</div>
<br />
<div>
    CATATAN: <?php echo CHtml::encode(CHtml::value($salePayment, 'note')); ?>
</div>

<br />


<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            &nbsp;
        </div>
        <div class="divtablecell sig2">
            <div>Hormat Kami,</div>
            <br/><br/><br/>
            <div><?php echo CHtml::encode(CHtml::value($salePayment, 'employeeIdAuthorized.name')); ?></div>

        </div>
    </div>
</div>