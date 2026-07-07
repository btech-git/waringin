<?php
//$receive as ReceiveHeader model
//$purchaseNumber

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
    <div style="font-size: larger">Cipta Makmur Abadi</div>
    <div style="font-size: 2.5em">PENERIMAAN BAHAN</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Penerimaan #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($receive->getCodeNumber(ReceiveHeader::CN_CONSTANT_PRODUCT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($receive, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Gudang</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($receive->warehouse->name); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">PO #</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode($receive->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT_PRODUCT)); ?></div>

                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Supplier</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($supplier, 'company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Alamat</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($supplier, 'address')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Telepon</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($supplier, 'phone')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Fax</div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($supplier, 'fax')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
        <th style="width: 3%">No.</th>
        <th style="width: 10%">Kode</th>
        <th style="text-align: center">Nama Bahan</th>
        <th style="width: 20%; text-align: center">Warna</th>
        <th style="width: 10%; text-align: center">Jumlah</th>
        <th style="width: 10%; text-align: center">Satuan</th>
    </tr>
    <?php $lastId = '';
    $nomor = 1; ?>
    <?php foreach ($receive->receiveDetails as $i => $detail): ?>
        <?php
        $purchaseDetail = $detail->purchaseDetail(array(
            'scopes' => 'resetScope',
            'with' => array(
                'productColorSize:resetScope',
            ),
                ));
        ?>
        <?php $productColorId = CHtml::value($purchaseDetail, 'productColorSize.product_color_id'); ?>
        <?php if ($lastId !== $productColorId && !$detail->is_inactive): ?>
            <tr class="titems">
                <td style="text-align: center;"><?php echo $nomor; ?></td>
                <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productColorSize.productColor.product.productCategory.productType.code')); ?><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productColorSize.productColor.product.productCategory.code')); ?><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productColorSize.productColor.product.code')); ?></td>
                <td>
                    <?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productColorSize.productColor.product.productCategory.productType.name')); ?>
                    <?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productColorSize.productColor.product.productCategory.name')); ?>
                    <?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productColorSize.productColor.product.name')); ?><br />
                    <?php echo CHtml::encode($receive->getSizeQuantityListInfoByProductColor($productColorId)); ?>
                </td>
                <td><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productColorSize.productColor.color.name')); ?></td>
                <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $receive->getTotalQuantityByProductColor($productColorId))); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($purchaseDetail, 'productColorSize.productColor.product.unit.name')); ?></td>
            </tr>
            <?php $nomor++; ?>
        <?php endif; ?>
        <?php $lastId = $productColorId; ?>
    <?php endforeach; ?>
    <?php for ($j = 4, $i = $i % $j + 1; $j > $i; $j--): ?>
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
        <td style="border-left: 1px solid; border-top: 2px solid; text-align:right;" colspan="4">Total</td>
        <td style="border-top: 2px solid; text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $receive->getReceiveQuantityTotal($receive))); ?></td>
        <td style="border-top: 2px solid; border-right: 1px solid"></td>
    </tr>
</table>

<div>Packing: <?php echo $receive->getPackingMethod($receive); ?></div>
<div class="memoCatatan">Catatan: <?php echo CHtml::encode(CHtml::value($receive, 'note')); ?></div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic; " class="divtable">
        <div style="" class="divtablecell sig1">
            <div>Penerima,</div>
            <div style="height: 50px;"></div>
            <div><?php echo CHtml::encode(CHtml::value($receive, 'employeeIdReceiver.name')); ?></div>
        </div>
        <div style="" class="divtablecell sig2">
            <div>Pengecek,</div>
            <div style="height: 50px;"></div>
            <div><?php echo CHtml::encode(CHtml::value($receive, 'employeeIdChecker.name')); ?></div>
        </div>
        <div style="" class="divtablecell sig3">
            <div>Admin,</div>
            <div style="height: 50px;"></div>
            <div><?php echo CHtml::encode(CHtml::value($receive, 'admin.name')); ?></div>
        </div>
    </div>
</div>