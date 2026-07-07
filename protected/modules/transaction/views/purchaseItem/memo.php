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

    .sig1 { width: 25% }
    .sig2 { width: 25% }
    .sig3 { width: 25% }
	.sig4 { width: 25% }
');
?>

<div id="memoheader">
    <div style="font-size: larger">PT. Waringin Plastindo Jaya</div>
    <div style="font-size: 2.5em">PEMBELIAN BARANG</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Pembelian #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($purchaseItem->getCodeNumber(PurchaseHeader::CN_CONSTANT_ITEM)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseItem, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Delivery</div>
                    <div class="divtablecell info hcolumn1value"><?php echo isset($purchaseItem->is_delivery) ? 'Diantar' : 'Ambil Sendiri'; ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Supplier</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Address</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.address')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Phone</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.phone')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Fax</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($purchaseItem, 'supplier.fax')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
        <th style="width: 5%">No.</th>
        <th>Nama Barang</th>
        <th>Quantity</th>
        <th>Satuan</th>
        <th colspan="2">Unit Price</th>
        <th colspan="2">Total</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($purchaseItem->purchaseDetailItems as $i => $detail): ?>
        <tr class="titems">
            <td style="text-align: center;"><?php echo $nomor; ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'product_name')); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'unit.name')); ?></td>
            <td style="text-align: right; border-right: 0px solid;">Rp</td>
            <td style="text-align: right; border-left: 0px solid;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
            </td>
            <td style="text-align: right; border-right: 0px solid;">Rp</td>
            <td style="text-align: right; border-left: 0px solid;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
            </td>
        </tr>
        <?php $nomor++; ?>
    <?php endforeach; ?>
    <?php for ($j = 12, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td style="border-right: 0px solid;">&nbsp;</td>
            <td style="border-left: 0px solid;">&nbsp;</td>
            <td style="border-right: 0px solid;">&nbsp;</td>
            <td style="border-left: 0px solid;">&nbsp;</td>
        </tr>
    <?php endfor; ?>
    <tr>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid;" colspan="2">Total Quantity</td>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($purchaseItem, 'totalQuantity')))); ?>
        </td>
        <td style="border-top: 2px solid;"></td>
        <td style="text-align: right; border-top: 2px solid;  border-left: 1px solid; "></td>
        <td style="text-align: right;border-right: 1px solid; border-top: 2px solid;">Total</td>
        <td style="text-align: right; border-top: 2px solid;">Rp</td>
        <td style="text-align: right; border-right: 1px solid; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseItem, 'subTotalItem'))); ?>
        </td>
    </tr>

    <tr>
        <td style="text-align: right; border-top: 1px solid;"></td>
        <td style="text-align: right; border-top: 1px solid;"></td>
        <td style="text-align: right; font-weight: bold; border-top: 1px solid;" colspan="2"></td>
        <td style="text-align: right; border-top: 1px solid;  border-left: 1px solid; "></td>
        <td style="text-align: right; font-weight: bold;border-top: 1px solid; border-right: 1px solid;">DP 1:</td>
        <td style="text-align: right; border-top: 1px solid;">Rp</td>
        <td style="text-align: right; font-weight: bold; border-right: 1px solid; border-top: 1px solid;">
            - <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', floor(CHtml::value($purchaseItem, 'downpayment_1')))); ?>
        </td>
    </tr>
</table>
<br />

<div class="memoCatatan">Catatan: <?php echo CHtml::encode(CHtml::value($purchaseItem, 'note')); ?></div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">

        <div  class="divtablecell sig2">
            <div>Mengetahui,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($purchaseItem, 'employeeIdAuthorized.name'));      ?></div>
        </div>
        <div  class="divtablecell sig3">
            <div>Disetujui,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($purchaseItem, 'employeeIdApproved.name'));      ?></div>
        </div>
        <div class="divtablecell sig4">
            <div >Supplier,</div>
        </div>
    </div>
</div>
