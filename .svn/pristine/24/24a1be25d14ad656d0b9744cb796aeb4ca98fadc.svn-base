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
	<div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: 2.5em">Supplier Invoice</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Supplier Invoice #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($model->getCodeNumber(SupplierInvoice::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Tanggal</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($model, 'date')))); ?></div>
                </div>
				
            </div>
        </div>

		<div class="divtablecell hcolumn2">
			
		</div>
    </div>
</div>

<br />

<table class="memo">
    <tr class="theader">
		<th style="text-align: center; width: 15%"">Invoice #</th>
		<th style="text-align: center; width: 15%">Date</th>
		<th style="text-align: center; width: 15%">Supplier</th>
		<th style="text-align: center; width: 5%" colspan="2">Total Invoice</th>
    </tr>
	<tr>
			
		<td style="text-align: center;">
			<?php echo CHtml::encode(isset($model->purchaseInvoiceHeader) 
				? $model->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT) 
				: ''); ?>
		</td>
		
		<td style="text-align: center;">
			<?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($model, 'purchaseInvoiceHeader.date'))); ?>
		</td>
		
		<td style="text-align: center;">
			<?php echo CHtml::encode(CHtml::value($model, 'purchaseInvoiceHeader.classifyHeader.receiveHeader.purchaseHeader.supplier.name')); ?>
		</td>
		<td style="text-align: right;">Rp</td>
		<td style="text-align: center;">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
					CHtml::value($model, 'purchaseInvoiceHeader.grandTotalByUpdate'))); ?>
		</td>
			
	</tr>
</table>


<div class="memoCatatan">Catatan: <?php echo CHtml::encode(CHtml::value($model, 'note')); ?></div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">

        <div  class="divtablecell sig2">
            <div>Mengetahui,</div>
			<div style="height: 50px;"></div>
			<div><?php //echo CHtml::encode(CHtml::value($model, 'employeeIdAuthorized.name'));  ?></div>
        </div>
        <div  class="divtablecell sig3">
            <div>Disetujui,</div>
			<div style="height: 50px;"></div>
			<div><?php //echo CHtml::encode(CHtml::value($model, 'employeeIdApproved.name'));  ?></div>
        </div>
		<div class="divtablecell sig4">
            <div >Supplier,</div>
        </div>
    </div>
</div>
