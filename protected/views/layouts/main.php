<?php /* @var $this Controller */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="language" content="en" />

        <!-- blueprint CSS framework -->
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print" />
        <!--[if lt IE 8]>
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/ie.css" media="screen, projection" />
        <![endif]-->

        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/custom.css" />
        <title><?php echo CHtml::encode($this->pageTitle); ?></title>
    </head>

    <body>

        <div class="container" id="page">

            <div id="header">
                <div id="logo"><?php echo CHtml::encode(Yii::app()->name); ?></div>
                <nav>
                    <ul class="nav">
                        <li class="dropdown">
                            <?php if (Yii::app()->user->checkAccess('master')): ?>
                                <?php echo CHtml::link('Master', array('/site/page', 'view' => 'master')); ?>
                            <?php endif; ?>
                            <ul>
                                <li style="font-weight: bold;">Bahan</li>
                                <li><?php echo CHtml::link('Bahan', array('/admin/product/admin')); ?></li>
                                <li><?php echo CHtml::link('Bahan Sampah', array('/admin/productWaste/admin')); ?></li>
                                <li><?php echo CHtml::link('Kategori Bahan', array('/admin/productCategory/admin')); ?></li>
                                <li><?php echo CHtml::link('Supplier Bahan', array('/admin/supplierProduct/admin')); ?></li>
                                <hr/>
                                <li style="font-weight: bold;">Barang</li>
                                <li><?php echo CHtml::link('Supplier Barang', array('/admin/supplier/admin')); ?></li>
                                <hr/>
                                <li style="font-weight: bold;">Barang</li>
                                <li><?php echo CHtml::link('Barang Jadi', array('/admin/item/admin')); ?></li>
                                <li><?php echo CHtml::link('Kategori Barang Jadi', array('/admin/itemCategory/admin', 'type' => 2)); ?></li>
                                <hr/>
                                <li style="font-weight: bold;">Data Lainnya</li>
                                <li><?php echo CHtml::link('Satuan', array('/admin/unit/admin')); ?></li>
                                <li><?php echo CHtml::link('Customer', array('/admin/customer/admin')); ?></li>
                                <li><?php echo CHtml::link('Employee', array('/admin/employee/admin')); ?></li>
                                <li><?php echo CHtml::link('Account', array('/admin/account/admin')); ?></li>
                                <li><?php echo CHtml::link('AccountCategory', array('/admin/accountCategory/admin')); ?></li>
                                <li><?php echo CHtml::link('Warehouse', array('/admin/warehouse/admin')); ?></li>
                            </ul>
                        </li>
                        <li class="dropdown">                
                            <?php if (Yii::app()->user->checkAccess('administrator')): ?>
                                <?php echo CHtml::link('User Profile', array('/admin/admin/admin')); ?>
                            <?php endif; ?>       
                        </li>
                        <li class="dropdown">
                            <?php
                            if (Yii::app()->user->checkAccess('purchaseCreate') ||
                                    Yii::app()->user->checkAccess('receiveCreate') ||
                                    Yii::app()->user->checkAccess('classifyCreate') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceCreate') ||
                                    Yii::app()->user->checkAccess('purchaseItemCreate') ||
                                    Yii::app()->user->checkAccess('receiveItemCreate') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceItemCreate') ||
                                    Yii::app()->user->checkAccess('saleCreate') ||
                                    Yii::app()->user->checkAccess('deliveryCreate') ||
                                    Yii::app()->user->checkAccess('saleReturnCreate')):
                                ?>                                                                             
                                <?php echo CHtml::link('Transaksi', array('/site/page', 'view' => 'transaction')); ?>
                            <?php endif; ?> 

                            <ul>
                                <?php
                                if (Yii::app()->user->checkAccess('purchaseCreate') ||
                                        Yii::app()->user->checkAccess('receiveCreate') ||
                                        Yii::app()->user->checkAccess('classifyCreate') ||
                                        Yii::app()->user->checkAccess('purchaseInvoiceCreate')):
                                    ?>                                             
                                    <li style="font-weight: bold;">Transaksi Bahan</li>
                                <?php endif; ?>        

                                <?php if (Yii::app()->user->checkAccess('purchaseCreate')): ?>                                                   
                                    <li><?php echo CHtml::link('Order Pembelian Bahan', array('/transaction/purchase/create')); ?></li>
                                <?php endif; ?>

                                <?php if (Yii::app()->user->checkAccess('receiveCreate')): ?>                                                
                                    <li><?php echo CHtml::link('Penerimaan Bahan', array('/transaction/receive/create')); ?></li>
                                <?php endif; ?>

                                <?php if (Yii::app()->user->checkAccess('classifyCreate')): ?>
                                    <li><?php echo CHtml::link('Sortir', array('/transaction/classify/create')); ?></li>
                                <?php endif; ?>

                                <?php if (Yii::app()->user->checkAccess('purchaseInvoiceCreate')): ?>                                                
                                    <li><?php echo CHtml::link('Rincian Laporan Pembelian Bahan', array('/transaction/purchaseInvoice/create')); ?></li>
                                <?php endif; ?>

                                <?php
                                if (Yii::app()->user->checkAccess('purchaseItemCreate') ||
                                        Yii::app()->user->checkAccess('receiveItemCreate') ||
                                        Yii::app()->user->checkAccess('purchaseInvoiceItemCreate')):
                                    ?>                                                   
                                    <li style="font-weight: bold;">Transaksi Barang</li>
                                <?php endif; ?>                                     
                                <?php if (Yii::app()->user->checkAccess('purchaseItemCreate')): ?>                                                  
                                    <li><?php echo CHtml::link('Order Pembelian Barang', array('/transaction/purchaseItem/create')); ?></li>						
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('receiveItemCreate')): ?>                                                  
                                    <li><?php echo CHtml::link('Penerimaan Barang', array('/transaction/receiveItem/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('purchaseInvoiceItemCreate')): ?>                                                
                                    <li><?php echo CHtml::link('Rincian Laporan Pembelian Barang', array('/transaction/purchaseInvoiceItem/create')); ?></li>
                                <?php endif; ?>

                                <?php
                                if (Yii::app()->user->checkAccess('saleCreate') ||
                                        Yii::app()->user->checkAccess('deliveryCreate') ||
                                        Yii::app()->user->checkAccess('saleReturnCreate')):
                                    ?>             				
                                    <li style="font-weight: bold;">Penjualan</li>
                                <?php endif; ?> 
                                <?php if (Yii::app()->user->checkAccess('saleCreate')): ?>                                                  
                                    <li><?php echo CHtml::link('Order Penjualan', array('/transaction/sale/create')); ?></li>						
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('deliveryCreate')): ?>                                                    
                                    <li><?php echo CHtml::link('Pengiriman', array('/transaction/delivery/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('saleReturnCreate')): ?>                                                     
                                    <li><?php echo CHtml::link('Retur Penjualan', array('/transaction/saleReturn/create')); ?></li>
                                <?php endif; ?>
                            </ul>
                        </li>	


                        <li class="dropdown">
                            <?php if (Yii::app()->user->checkAccess('purchasePaymentCreate') ||
                                Yii::app()->user->checkAccess('saleReceiptCreate') ||
                                Yii::app()->user->checkAccess('salePaymentCreate') ||
                                Yii::app()->user->checkAccess('expenseCreate') ||
                                Yii::app()->user->checkAccess('depositCreate') ||
                                Yii::app()->user->checkAccess('journalVoucherCreate')):
                            ?>                                      
                                <?php echo CHtml::link('Accounting', array('/site/page', 'view' => 'accounting')); ?>
                            <?php endif; ?>
                            <ul>
                                <?php if (Yii::app()->user->checkAccess('purchasePaymentCreate')): ?>                                           
                                    <li style="font-weight: bold;">Pembelian</li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('purchasePaymentCreate')): ?>
                                    <li><?php echo CHtml::link('Pembayaran Pembelian', array('/transaction/purchasePayment/adminItem')); ?></li>
                                <?php endif; ?>

                                <?php if (Yii::app()->user->checkAccess('saleReceiptCreate') ||
                                    Yii::app()->user->checkAccess('salePaymentCreate') ||
                                    Yii::app()->user->checkAccess('saleInvoiceCreate')):
                                ?>                                            
                                    <li style="font-weight: bold;">Penjualan</li>
                                <?php endif; ?> 

                                <?php if (Yii::app()->user->checkAccess('saleInvoiceCreate')): ?>  
                                    <li><?php echo CHtml::link('Invoice Penjualan', array('/transaction/saleInvoice/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('saleReceiptCreate')): ?>  
                                    <li><?php echo CHtml::link('Tanda Terima Penjualan', array('/transaction/saleReceipt/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('salePaymentCreate')): ?>                                              
                                    <li><?php echo CHtml::link('Pelunasan Penjualan', array('/transaction/salePayment/create')); ?></li>
                                <?php endif; ?>

                                <?php if (Yii::app()->user->checkAccess('expenseCreate') ||
                                    Yii::app()->user->checkAccess('depositCreate') ||
                                    Yii::app()->user->checkAccess('journalVoucherCreate')):
                                ?>                                              
                                    <li style="font-weight: bold;">Kas / Bank</li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('expenseCreate')): ?>                                                     
                                    <li><?php echo CHtml::link('Pengeluaran Kas / Bank', array('/transaction/expense/create')); ?></li>						
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('depositCreate')): ?>                                                     
                                    <li><?php echo CHtml::link('Penerimaan Kas / Bank', array('/transaction/deposit/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('journalVoucherCreate')): ?>                                                     
                                    <li><?php echo CHtml::link('Jurnal Umum', array('/transaction/journalVoucher/create')); ?></li>
                                <?php endif; ?>
                            </ul>   
                        </li>

                        <li class="dropdown">
                            <?php if (Yii::app()->user->checkAccess('pressCreate') ||
                                Yii::app()->user->checkAccess('productionRequestCreate') ||
                                Yii::app()->user->checkAccess('productionMaterialCreate') ||
                                Yii::app()->user->checkAccess('productionReceiveCreate') ||
                                Yii::app()->user->checkAccess('adjustmentMaterialCreate') ||
                                Yii::app()->user->checkAccess('adjustmentFinishedGoodsCreate')):
                            ?> 			
                                    <?php echo CHtml::link('Produksi', array('/site/page', 'view' => 'production')); ?>
                                <?php endif; ?>    
                            <ul>
                                <?php if (Yii::app()->user->checkAccess('pressCreate')): ?>                                             
                                    <li><?php echo CHtml::link('Press', array('/transaction/press/create')); ?></li>
                                <?php endif; ?>	
                                <?php if (Yii::app()->user->checkAccess('productionRequestCreate')): ?>                                                 
                                    <li><?php echo CHtml::link('Bon Permintaan Bahan Produksi', array('/transaction/productionRequest/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('productionMaterialCreate')): ?>                                                 
                                    <li><?php echo CHtml::link('Bukti Pengiriman Bahan Produksi', array('/transaction/productionMaterial/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('productionReceiveCreate')): ?>                                                 
                                    <li><?php echo CHtml::link('Bukti Penerimaan Barang Jadi', array('/transaction/productionReceive/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('adjustmentMaterialCreate')): ?>                                                 
                                    <li><?php echo CHtml::link('Penyesuaian Bahan Baku', array('/transaction/adjustmentMaterial/create')); ?></li>
                                <?php endif; ?>
                                <?php if (Yii::app()->user->checkAccess('adjustmentFinishedGoodsCreate')): ?>                                                 
                                    <li><?php echo CHtml::link('Penyesuaian Barang Jadi', array('/transaction/adjustmentFinishedGoods/create')); ?></li>
                                <?php endif; ?>
                            </ul>
                        </li>

                        <li class="dropdown">
                            <?php /*
                            if (Yii::app()->user->checkAccess('purchaseView') ||
                                    Yii::app()->user->checkAccess('receiveView') ||
                                    Yii::app()->user->checkAccess('classifyView') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceView') ||
                                    Yii::app()->user->checkAccess('purchaseItemView') ||
                                    Yii::app()->user->checkAccess('receiveItemView') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceItemView') ||
                                    Yii::app()->user->checkAccess('saleView') ||
                                    Yii::app()->user->checkAccess('deliveryView') ||
                                    Yii::app()->user->checkAccess('saleReturnView')):
                                */?>                     
                                <?php if (Yii::app()->user->checkAccess('administrator')): ?>                                 
                                    <?php echo CHtml::link('Management', array('/site/page', 'view' => 'revision')); ?>
                                <?php endif; ?>
                            <ul>
                                <?php /*
                                if (Yii::app()->user->checkAccess('purchaseView') ||
                                    Yii::app()->user->checkAccess('receiveView') ||
                                    Yii::app()->user->checkAccess('classifyView') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceView')):
                                */?>                                           
                                    <li style="font-weight: bold;">Manajemen Bahan</li>
                                <?php //endif; ?>   
                                <?php //if (Yii::app()->user->checkAccess('purchaseView')): ?>                                                 
                                    <li><?php echo CHtml::link('Order Pembelian Bahan', array('/transaction/purchase/admin')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('receiveView')): ?>                                                 
                                    <li><?php echo CHtml::link('Penerimaan Bahan', array('/transaction/receive/admin')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('classifyView')): ?>                                                 
                                    <li><?php echo CHtml::link('Sortir', array('/transaction/classify/admin')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('purchaseInvoiceView')): ?>                                                 
                                    <li><?php echo CHtml::link('Rincian Laporan Pembelian Bahan', array('/transaction/purchaseInvoice/admin')); ?></li>
                                <?php //endif; ?>    

                                <?php /*if (Yii::app()->user->checkAccess('purchaseItemView') ||
                                    Yii::app()->user->checkAccess('receiveItemView') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceItemView')):
                                */?>                                                  
                                    <li style="font-weight: bold;">Manajemen Barang</li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('purchaseItemView')): ?>                                                  
                                    <li><?php echo CHtml::link('Order Pembelian Barang', array('/transaction/purchaseItem/admin')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('receiveItemView')): ?>                                                  
                                    <li><?php echo CHtml::link('Penerimaan Barang', array('/transaction/receiveItem/admin')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('purchaseInvoiceItemView')): ?>                                                  
                                    <li><?php echo CHtml::link('Faktur Pembelian Barang', array('/transaction/purchaseInvoiceItem/admin')); ?></li>
                                <?php //endif; ?>

                                <?php /*
                                if (Yii::app()->user->checkAccess('saleView') ||
                                    Yii::app()->user->checkAccess('deliveryView') ||
                                    Yii::app()->user->checkAccess('saleReturnView')):
                                */?>                                                 
                                    <li style="font-weight: bold;">Manajemen Penjualan</li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('saleView')): ?>                                                
                                    <li><?php echo CHtml::link('Order Penjualan Barang', array('/transaction/sale/admin')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('deliveryView')): ?>                                                
                                    <li><?php echo CHtml::link('Pengiriman Barang', array('/transaction/delivery/admin')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('saleReturnView')): ?>
                                    <li><?php echo CHtml::link('Retur Penjualan', array('/transaction/saleReturn/admin')); ?></li>
                                <?php //endif; ?>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <?php /*
                            if (Yii::app()->user->checkAccess('purchaseReport') ||
                                    Yii::app()->user->checkAccess('receiveReport') ||
                                    Yii::app()->user->checkAccess('purchaseItemReport') ||
                                    Yii::app()->user->checkAccess('receiveItemReport') ||
                                    Yii::app()->user->checkAccess('classifyReport') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceReport') ||
                                    Yii::app()->user->checkAccess('purchaseMaterialReport') ||
                                    Yii::app()->user->checkAccess('pressReport')):
                                */?>                
                            <?php if (Yii::app()->user->checkAccess('administrator')): ?>
                                    <?php echo CHtml::link('Report', array('/site/page', 'view' => 'report')); ?>
                                <?php endif; ?>    
<!--                            <ul>-->
                                <?php /*
                                if (Yii::app()->user->checkAccess('purchaseReport') ||
                                    Yii::app()->user->checkAccess('receiveReport')):
                                ?>                                               
                                    <li style="font-weight: bold;">Bahan</li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('purchaseReport')): ?>                                                 
                                    <li><?php echo CHtml::link('Order Pembelian Bahan', array('/report/purchase/summary')); ?></li>
                                    <li><?php echo CHtml::link('Order Pembelian Bahan (summary)', array('/report/purchaseSummary/summary')); ?></li>
                                <?php //endif; ?>

                                <?php //if (Yii::app()->user->checkAccess('receiveReport')): ?> 
                                    <li><?php echo CHtml::link('Penerimaan Bahan', array('/report/receive/summary')); ?></li>
                                    <li><?php echo CHtml::link('Penerimaan Bahan (summary)', array('/report/receiveSummary/summary')); ?></li>
                                    <li><?php echo CHtml::link('Stock Check', array('/report/stockCheckOnly/summary')); ?></li>
                                <?php //endif; ?>
                                <?php /*
                                if (Yii::app()->user->checkAccess('purchaseItemReport') ||
                                    Yii::app()->user->checkAccess('receiveItemReport')):
                                ?>                                                  
                                    <li style="font-weight: bold;">Barang</li>
                                <?php //endif; ?>    
                                <?php //if (Yii::app()->user->checkAccess('purchaseItemReport')): ?>                                                    
                                    <li><?php echo CHtml::link('Order Pembelian Barang', array('/report/purchaseItem/summary')); ?></li>
                                    <li><?php echo CHtml::link('Order Pembelian Barang (Summary)', array('/report/purchaseItemSummary/summary')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('receiveItemReport')): ?>    
                                    <li><?php echo CHtml::link('Penerimaan Barang', array('/report/receiveItem/summary')); ?></li>
                                    <li><?php echo CHtml::link('Penerimaan Barang (Summary)', array('/report/receiveItemSummary/summary')); ?></li>
                                <?php //endif; ?>
                                <?php /*
                                if (Yii::app()->user->checkAccess('classifyReport') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceReport') ||
                                    Yii::app()->user->checkAccess('purchaseInvoiceItemReport') ||
                                    Yii::app()->user->checkAccess('purchaseMaterialReport')):
                                ?>                                                  
                                    <li style="font-weight: bold;">Lainnya</li>
                                <?php //endif; ?>	
                                <?php //if (Yii::app()->user->checkAccess('classifyReport')): ?>                                                 
                                    <li><?php echo CHtml::link('Sortir', array('/report/classify/summary')); ?></li>
                                    <li><?php echo CHtml::link('Sortir (Summary)', array('/report/classifySummary/summary')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('purchaseInvoiceReport')): ?>                                                 
                                    <li><?php echo CHtml::link('Faktur Pembelian Bahan', array('/report/purchaseInvoice/summary')); ?></li>
                                    <li><?php echo CHtml::link('Faktur Pembelian Bahan (Summary)', array('/report/purchaseInvoiceSummary/summary')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('purchaseInvoiceItemReport')): ?>                                                 
                                    <li><?php echo CHtml::link('Faktur Pembelian Barang', array('/report/purchaseInvoiceItem/summary')); ?></li>
                                    <li><?php echo CHtml::link('Faktur Pembelian Barang (Summary)', array('/report/purchaseInvoiceItemSummary/summary')); ?></li>
                                <?php //endif; ?>
                                <?php //if (Yii::app()->user->checkAccess('pressReport')): ?>                                                  
                                    <li style="font-weight: bold;">Produksi</li>
                                <?php //endif; ?>	
                                <?php //if (Yii::app()->user->checkAccess('pressReport')): ?>                                                 
                                    <li><?php echo CHtml::link('Press', array('/report/press/summary')); ?></li>
                                    <li><?php echo CHtml::link('Press (Summary)', array('/report/pressSummary/summary')); ?></li> 
                                <?php //endif; */?>    
<!--                            </ul>-->
                        </li>
                        <!--			</ul>-->
                        <li class="dropdown">                
                            <?php if (Yii::app()->user->isGuest): ?>
                                <?php echo CHtml::link('Login', array('/site/login')); ?>
                            <?php endif; ?>
                        </li>              
                    </ul>  

                    <!--            For Logout-->
                    <div class="nav-right">
                        <?php if (!Yii::app()->user->isGuest): ?>
                            <?php echo CHtml::link('Logout (' . Yii::app()->user->name . ')', array('/site/logout')); ?>
                        <?php endif; ?> 
                    </div>  
            </div><!-- header -->

            <?php if (isset($this->breadcrumbs)): ?>
                <?php $this->widget('zii.widgets.CBreadcrumbs', array(
                    'links' => $this->breadcrumbs,
                )); ?><!-- breadcrumbs -->
            <?php endif ?>

            <?php echo $content; ?>

            <div class="clear"></div>

            <div id="footer">
                Copyright &copy; <?php echo date('Y'); ?> by PT. Waringin Plastindo Jaya<br/>
                Powered by <?php echo CHtml::link('BloomingTech', 'http://www.bloomingtech.com'); ?>
            </div><!-- footer -->
        </div><!-- page -->
    </body>
</html>
