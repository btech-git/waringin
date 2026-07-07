<?php

class SalePaymentDetail extends SalePaymentDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getTotalInvoice()
	{
		return $total = ($this->saleInvoice === null) ? 0.00 : $this->saleInvoice->grand_total;
	}
	
	public function getTotalPayment()
	{
		return $total = ($this->saleInvoice === null) ? 0.00 : $this->saleInvoice->payment_total;
	}
	
	public function getTotalReturn()
	{
		return $total = ($this->saleInvoice === null) ? 0.00 : $this->saleInvoice->return_total;
	}
}