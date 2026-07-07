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
    <div style="font-size: larger">PT. Waringin Plastindo Jaya</div>
    <div style="font-size: 2.5em">PENGIRIMAN BARANG</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Pengiriman #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($delivery->getCodeNumber(DeliveryHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal Pengiriman</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($delivery, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">SO #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($delivery->saleHeader->getCodeNumber(SaleHeader::CN_CONSTANT)); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Customer</div>
                    <div class="divtablecell info hcolumn2value">
                        <?php echo CHtml::encode($delivery->saleHeader->customer->company); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Alamat</div>
                    <div class="divtablecell info hcolumn2value">
                        <?php echo nl2br(CHtml::encode($delivery->saleHeader->customer->address)); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Kota</div>
                    <div class="divtablecell info hcolumn2value">
                        <?php echo CHtml::encode($delivery->saleHeader->customer->city); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Telp</div>
                    <div class="divtablecell info hcolumn2value">
                        <?php echo CHtml::encode($delivery->saleHeader->customer->phone); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Fax</div>
                    <div class="divtablecell info hcolumn2value">
                        <?php echo CHtml::encode($delivery->saleHeader->customer->fax); ?>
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
        <th style="text-align: center">Nama Barang</th>
        <th style="width: 10%; text-align: center">Quantity Order</th>
        <th style="width: 10%; text-align: center">Quantity Kirim</th>
        <th style="width: 10%; text-align: center">Berat</th>
        <th style="width: 10%; text-align: center">Satuan</th>
    </tr>
    <?php $lastId = '';
    $nomor = 1; ?>
    <?php foreach ($delivery->deliveryDetails as $i => $detail): ?>


        <tr class="titems">
            <td style="text-align: center;"><?php echo $nomor; ?></td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.name')); ?>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->saleDetail->quantity)); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->quantity)); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->weight)); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'saleDetail.item.unit.name')); ?></td>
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
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
    <tr>
        <td style="border-left: 1px solid; border-top: 2px solid; text-align:right;" colspan="3">Total</td>
        <td style="border-top: 2px solid; text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($delivery, 'total'))); ?></td>
        <td style="border-top: 2px solid; border-right: 0px solid"></td>
        <td style="border-top: 2px solid; border-right: 1px solid"></td>
    </tr>
</table>

<div class="memoCatatan">Catatan: <?php echo CHtml::encode(CHtml::value($delivery, 'note')); ?></div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">

        <div  class="divtablecell sig2">
            <div>Mengetahui,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($purchaseItem, 'employeeIdAuthorized.name'));   ?></div>
        </div>
        <div  class="divtablecell sig3">
            <div>Disetujui,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($purchaseItem, 'employeeIdApproved.name'));   ?></div>
        </div>
        <div class="divtablecell sig4">
            <div >Customer,</div>
        </div>
    </div>
</div>