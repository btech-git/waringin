<?php

class SalePaymentHeader extends SalePaymentHeaderBase
{
	const CN_CONSTANT = 'SPAY';
    
        public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getTotalDetailInvoice()
	{
		$total  = 0.00;
		
		foreach($this->salePaymentDetails(array(
			'condition' => 'salePaymentDetails.is_inactive = 0'
		)) as $detail)
			$total += $detail->totalInvoice;
		
		return $total;
	}
	
	public function getTotalAmount()
	{
		$total = 0.00;
		
		foreach ($this->salePaymentDetails(array(
			'condition' => 'salePaymentDetails.is_inactive = 0'
		)) as $detail)
			$total += $detail->amount;
		
		return $total;
	}
	
	public function getTotalSaleReturn()
	{
		$total  = 0.00;
		
		foreach($this->salePaymentDetails as $detail)
			$total += $detail->totalReturn;
		
		return $total;
	}
	
	public function getRemaining()	//remaining = total invoice - has paid - total return - current payment
	{
            $saleReceiptTotal = 0.00;
            if($this->sale_receipt_header_id != null)
                $saleReceiptTotal = $this->saleReceiptHeader->grand_total;
            
            
		return $saleReceiptTotal - $this->getTotalAmount();
	}
	
//	public function getClaim(){
//		return $this->getTotalDetailInvoice() - $this->getTotalSaleReturn();
//	}

	public function getTotalDetailPaidInvoice()
	{
		$total  = 0.00;
		
		foreach($this->salePaymentDetails as $detail)
			$total += $detail->amount;
		
		return $total;
	}
	
	public function getTotalReceivable()
	{
		return $this->getTotalDetailInvoice() - $this->getTotalDetailPaidInvoice() - $this->getTotalSaleReturn();
	}
}