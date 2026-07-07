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

    .hcolumn1header { width: 45% }
    .hcolumn1value { width: 55% }
    .hcolumn2header { width: 45% }
    .hcolumn2value { width: 55% }

    .sig1 { width: 100% }
');
?>

<div id="memoheader">
    <div style="font-size: larger">PT. Waringin Plastindo Jaya</div>
    <div style="font-size: 2.5em">FAKTUR PENJUALAN BARANG</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Invoice #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($saleInvoice->getCodeNumber(SaleInvoice::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleInvoice, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Jatuh Tempo</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleInvoice, 'due_date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Pengiriman #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($deliveryHeader->getCodeNumber($deliveryHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">SO #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($deliveryHeader->saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT)); ?></div>
                </div>


            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">No Customer</div>
                    <div class="divtablecell info hcolumn1value">
                        <?php echo CHtml::encode($saleInvoice->deliveryHeader->saleHeader->customer->code); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Customer</div>
                    <div class="divtablecell info hcolumn1value">
                        <?php echo CHtml::encode($saleInvoice->deliveryHeader->saleHeader->customer->company); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Alamat</div>
                    <div class="divtablecell info hcolumn1value">
                        <?php echo CHtml::encode($saleInvoice->deliveryHeader->saleHeader->customer->address); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Kota</div>
                    <div class="divtablecell info hcolumn1value">
                        <?php echo CHtml::encode($saleInvoice->deliveryHeader->saleHeader->customer->city); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Telp</div>
                    <div class="divtablecell info hcolumn1value">
                        <?php echo CHtml::encode($saleInvoice->deliveryHeader->saleHeader->customer->phone); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Fax</div>
                    <div class="divtablecell info hcolumn1value">
                        <?php echo CHtml::encode($saleInvoice->deliveryHeader->saleHeader->customer->fax); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />
<table class="memo">
    <tr id="theader">
        <th style="width: 3%">No.</th>
        <th>Nama Barang</th>
        <th style="width: 5%">Quantity</th>
        <th style="width: 10%" colspan="2">Harga</th>
        <th style="width: 15%" colspan="2">Total</th>
    </tr>
    <?php $lastId = ''; ?>
    <?php $number = 0; ?>
    <?php $details = $deliveryHeader->deliveryDetails(); ?>
    <?php foreach ($details as $i => $detail): ?>

        <?php $number++; ?>
        <tr class="titems">
            <td style="text-align: center"><?php echo $number; ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.name')); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->quantity)); ?></td>
            <td style="width: 3%; border-right: none">Rp. </td>
            <td style="text-align: right; border-left: none"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleDetail.unit_price'))); ?></td>
            <td style="width: 3%; border-right: none">Rp. </td>
            <td style="text-align: right; border-left: none"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?></td>
        </tr>


    <?php endforeach; ?>
    <?php for ($j = 10, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td style="width: 3%; border-right: none">&nbsp;</td>
            <td style="text-align: right; border-left: none">&nbsp;</td>
            <td style="width: 3%; border-right: none">&nbsp;</td>
            <td style="text-align: right; border-left: none">&nbsp;</td>
        </tr>
    <?php endfor; ?>
    <tr>
        <td style="border-top: 2px solid; font-weight: bold; text-align: right" colspan="5">Sub Total</td>
        <td style="border-top: 2px solid">Rp. </td>
        <td style="border-top: 2px solid; border-right:1px solid; font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($deliveryHeader, 'subTotal'))); ?></td>
    </tr>
</table>

<div style="text-transform: capitalize">
    Terbilang:
    <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($deliveryHeader, 'subTotal')))); ?>
    rupiah
</div>

<br />

<div>Catatan: <?php echo CHtml::encode(CHtml::value($saleInvoice, 'note')); ?></div>

<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">

        </div>
    </div>
</div>