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
    <div style="font-size: 2.5em">Bukti Penerimaan Barang Jadi</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">BPBJ #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($productionReceive->getCodeNumber(ProductionReceiveHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($productionReceive, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal Produksi</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($productionReceive, 'date_production')))); ?></div>
                </div>
				
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">NP BPBJ</div>
                    <div class="divtablecell info hcolumn1value">&nbsp;</div>
                </div>
				<div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Foreman</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($productionReceive->employee->name); ?></div>
                </div>
			</div>
        </div>
    </div>
</div>

<br />

<table class="memo">
    <tr id="theader">
		<th>Nama</th>
		<th style="width: 10%">Jumlah</th>
		<th style="width: 10%">Berat</th>
		<th style="width: 10%">Satuan</th>
		<th style="width: 20%">Keterangan</th>
    </tr>
	
	<?php foreach ($productionReceive->productionReceiveDetails as $i => $detail): ?>
		<tr class="titems">
			<td><?php echo CHtml::encode(CHtml::value($detail, 'item.name')); ?></td>
			
			<td style="text-align: center; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
			<td style="text-align: right; "><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'weight'))); ?></td>
			<td style="text-align: center; "><?php echo CHtml::encode(CHtml::value($detail, 'item.unit.name')); ?></td>
			<td><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
		</tr>
		
    <?php endforeach; ?>
    <?php for ($j = 12, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
	<tr>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid; border-right: 1px solid;" >Total</td>
		<td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid; border-right: 1px solid;">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00',
				floor(CHtml::value($productionReceive, 'totalQuantity')))); ?>
		</td>
		<td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid; border-right: 1px solid;">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00',
				floor(CHtml::value($productionReceive, 'totalWeight')))); ?>
		</td>
        <td style="text-align: right; font-weight: bold; border-left: 1px solid; border-top: 2px solid; border-right: 1px solid;" colspan="2">
    </tr>
</table>
<br />

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">
        <div  class="divtablecell sig1">
            <div>Admin Produksi</div>
        </div>
		 <div  class="divtablecell sig2">
            <div>Admin Gudang Jadi</div>
        </div>
    </div>
</div>
