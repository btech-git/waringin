<?php
//$saleInvoice as SaleInvoice model
//$deliveryNumber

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

    .sig1 { width: 25% }
    .sig2 { width: 50% }
    .sig3 { width: 25% }
');
?>

<div id="memoheader">
    <div style="font-size: larger">PT. Waringin Plastindo Jaya</div>
    <div style="font-size: 2.5em">Rincian Laporan Pembelian Barang</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Purchase Invoice Item #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($purchaseInvoiceItem->getCodeNumber(PurchaseInvoiceItem::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseInvoiceItem, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Jatuh Tempo</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseInvoiceItem, 'due_date')))); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Receive #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo $purchaseInvoiceItem->receiveHeader ? $purchaseInvoiceItem->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT_ITEM) : ''; ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal Penerimaan</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseInvoiceItem, 'receiveHeader.date')))); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
        <th>No</th>
        <th>Nama Barang</th>
        <th>Satuan</th>
        <th>Unit Price</th>
        <th>Total</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($purchaseInvoiceItem->receiveHeader->receiveDetailItems as $i => $detail): ?>

        <tr class="titems">
            <td style="text-align: center"><?php echo $nomor; ?></td>

            <td style="text-align: left">
                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.product_name')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetailItem.unit.name')); ?>
            </td>				

            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'purchaseDetailItem.unit_price'))); ?>
            </td>

            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
            </td>

        </tr>
        <?php $nomor++; ?>


    <?php endforeach; ?>
    <?php for ($j = 4, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
    <tr class="titems">
        <td colspan="4" style="border-top: 2px solid #555; text-align: right; font-weight: bold;">Total </td>
        <td style="border-top: 2px solid #555; text-align: right; font-weight: bold;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceItem, 'totalInvoice'))); ?>
        </td>
    </tr>
    <tr class="titems">
        <td colspan="4" style="border-top: 2px solid #555; text-align: right; font-weight: bold;">DP 1</td>
        <td style="border-top: 2px solid #555; text-align: right; font-weight: bold;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceItem, 'downpayment_1'))); ?>
        </td>
    </tr>
</table>

<div class="memoCatatan">Catatan: <?php echo CHtml::encode(CHtml::value($purchaseInvoiceItem, 'note')); ?></div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic; " class="divtable">
        <div style="" class="divtablecell sig1">
            <div>Penerima,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($saleInvoice, 'employeeIdSaleInvoicer.name'));     ?></div>
        </div>
        <div style="" class="divtablecell sig2">
            <div>Pengecek,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($saleInvoice, 'employeeIdChecker.name'));     ?></div>
        </div>
        <div style="" class="divtablecell sig3">
            <div>Admin,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($saleInvoice, 'admin.name'));     ?></div>
        </div>
    </div>
</div>