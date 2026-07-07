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
    .hcolumn2header { width: 40% }
    .hcolumn2value { width: 60% }

    .sig1 { width: 25% }
    .sig2 { width: 25% }
    .sig3 { width: 25% }
');
?>

<div id="memoheader">
    <div style="font-size: larger">PT. Waringin Plastindo Jaya</div>
    <div style="font-size: 2.5em">Bon Permintaan Bahan Baku</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">BPBP #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($productionRequest->getCodeNumber(ProductionRequestHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal Produksi</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($productionRequest, 'date_production')))); ?></div>
                </div>

            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal Permintaan</div>
                    <div class="divtablecell info hcolumn1value">
						<?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($productionRequest, 'date_request')))); ?>
					</div>
                </div>
				<div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal Serah Terima</div>
                    <div class="divtablecell info hcolumn1value">
						<?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($productionRequest, 'date_handover')))); ?>
					</div>
                </div>
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
        <th style="width: 5%">No.</th>
        <th>Nama</th>
        <th style="width: 10%">Kategori</th>
        <th style="width: 10%">Jumlah</th>
        <th style="width: 10%">Berat</th>
        <th style="width: 10%">Satuan</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($productionRequest->productionRequestDetails as $i => $detail): ?>
        <tr class="titems">
            <td style="text-align: center;"><?php echo $nomor; ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'product.productCategoryIdTop.name')); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
            <td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight'))); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?></td>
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
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid; border-right: 1px solid;" colspan="3">Total</td>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid; border-right: 1px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', floor(CHtml::value($productionRequest, 'totalQuantity')))); ?>
        </td>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid; border-right: 1px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', floor(CHtml::value($productionRequest, 'totalWeight')))); ?>
        </td>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid; border-right: 1px solid;"></td>
    </tr>
</table>

<div>
	Catatan: <?php echo CHtml::encode($productionRequest->note); ?>
</div>

<br/>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">

        <div  class="divtablecell sig1">
            <div>Menyetujui,</div>
            <div style="height: 50px;"></div>
            <div>PPIC</div>
        </div>
        <div  class="divtablecell sig2">
            <div>Pengirim,</div>
            <div style="height: 50px;"></div>
            <div>Koor Gudang</div>
        </div>
        <div  class="divtablecell sig4">
            <div>Penerima,</div>
            <div style="height: 50px;"></div>
            <div>Foreman Prod</div>
        </div>
    </div>
</div>
