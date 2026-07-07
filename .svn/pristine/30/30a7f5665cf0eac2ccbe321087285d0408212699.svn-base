<?php

class SaleInvoice extends SaleInvoiceBase
{
        //custom attribute
	public $saleOrderId;
	public $soCnOrdinal;
	public $soCnMonth;
	public $soCnYear;
    
        const CN_CONSTANT = 'SLI';
        
        public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getTotalPayment()
	{
		$total = 0.00;
		
		foreach ($this->salePaymentDetails as $detail)
			$total += $detail->amount;
		
        }
        
        public function getTotalReturn()
	{
		$total = 0.00;
		foreach ($this->salePaymentDetails as $detail)
		{
			$saleReturnHeader = ($detail->salePaymentHeader === null) ? '' : $detail->salePaymentHeader->saleReturnHeader;
			
			if ($detail->is_return_deduction)
				$total += ($saleReturnHeader === null) ? 0.00 : $saleReturnHeader->grandTotal;
		}
		
		return $total;
	}
        
        public function getTotalSale()
	{
		return ($this->deliveryHeader === null) ? 0.00 : $this->deliveryHeader->subTotal;
	}
        
        public function getPaymentRemaining()
	{
		return $this->grand_total - $this->payment_total - $this->return_total;
	}
        
        public function searchBySaleReceipt()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = "t.id NOT IN (
                        SELECT sale_invoice_id 
                        FROM " . SaleReceiptDetail::model()->tableName() . " 
                        WHERE is_inactive = 0)";

		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.delivery_header_id', $this->delivery_header_id);
		$criteria->compare('t.is_inactive', 0);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}
        
        public function searchBySalePayment()
	{	
		$criteria = new CDbCriteria;

		$criteria->order = 't.id DESC';
//		$criteria->condition = "EXISTS (
//			SELECT grand_total - payment_total - return_total AS remaining 
//			FROM " . SaleInvoice::model()->tableName() . " 
//			WHERE t.id = id
//			HAVING remaining > 0
//		)";
		
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.due_date', $this->due_date, true);
		$criteria->compare('t.delivery_header_id',$this->delivery_header_id);
		$criteria->compare('t.is_inactive', 0);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}
}