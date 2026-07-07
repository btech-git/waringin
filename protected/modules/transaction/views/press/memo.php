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
    <div style="font-size: 2.5em">BARANG PRESS</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Press #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($press->getCodeNumber(PressHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($press, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Delivery</div>
                    <div class="divtablecell info hcolumn1value"><?php echo isset($press->is_delivery) ? 'Diantar' : 'Ambil Sendiri'; ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Classify #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($press->classifyHeader->getCodeNumber(ClassifyHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Purchase #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($press->classifyHeader->receiveHeader->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Supplier</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($press, 'classifyHeader.receiveHeader.purchaseHeader.supplier.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Address</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($press, 'classifyHeader.receiveHeader.purchaseHeader.supplier.address')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Phone</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($press, 'classifyHeader.receiveHeader.purchaseHeader.supplier.phone')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Fax</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($press, 'classifyHeader.receiveHeader.purchaseHeader.supplier.fax')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
<br />

<h2>Product</h2>
<table class="memo">
    <tr class="theader">
        <th style="width: 5%">No.</th>
        <th>Nama Barang</th>
        <th>Quantity</th>
        <th>Berat</th>
        <th style="width: 10%">Satuan</th>
        <th style="width: 10%">Memo</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($press->pressDetailProducts as $i => $detail): ?>
        <tr class="titems">
            <td style="text-align: center;"><?php echo $nomor; ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.name')); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'classifyDetail.product.unit.name')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
        </tr>
        <?php $nomor++; ?>
    <?php endforeach; ?>
    <?php for ($j = 12, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
    <tr>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid;" colspan="2">Total</td>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($press, 'totalQuantity')))); ?>
        </td>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', floor(CHtml::value($press, 'totalWeight')))); ?>
        </td>
        <td style="text-align: right; border-right: 0px solid; border-top: 2px solid;"></td>
        <td style="text-align: right; border-right: 1px solid; border-top: 2px solid;"></td>
    </tr>
</table>
<br />

<div class="memoCatatan">Catatan: <?php echo CHtml::encode(CHtml::value($press, 'note')); ?></div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">

        <div  class="divtablecell sig2">
            <div>Mengetahui,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($press, 'employeeIdAuthorized.name'));    ?></div>
        </div>
        <div  class="divtablecell sig3">
            <div>Disetujui,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($press, 'employeeIdApproved.name'));    ?></div>
        </div>
        <div class="divtablecell sig4">
            <div >Supplier,</div>
        </div>
    </div>
</div>
