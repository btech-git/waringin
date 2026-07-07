<?php

class SaleHeader extends SaleHeaderBase
{
	const CN_CONSTANT = 'SLE';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getSubTotal()
	{
		$total = 0.00;

		foreach ($this->saleDetails as $detail)
			$total += $detail->total;

		return $total;
	}

	public function getGrandTotal()
	{
		return $this->subTotal 
			- $this->getDiscountAmount()
			+ $this->shipping_fee
			+ $this->getCalculatedTax()
			;
	}
	
	public function getDiscountAmount()
	{
		return $this->discount / 100 * $this->getSubTotal();
	}
	
	public function getTaxPercentage()
	{
		return ($this->is_tax == 1) ? 10 : 0;
	}
	
	public function getCalculatedTax()
	{
		return ($this->subTotal - $this->discountAmount) * ($this->taxPercentage / 100);
	}
	
//	public function searchByDelivery()
//	{
//		$dataProvider = $this->search();
//
//		$dataProvider->criteria->compare('t.is_inactive', 0);	//select active purchase header
//		$dataProvider->criteria->addCondition('
//			NOT EXISTS (
//				SELECT deliveryHeader.sale_header_id 
//				FROM '. DeliveryHeader::model()->tableName(). ' AS deliveryHeader
//				WHERE deliveryHeader.is_inactive = 0
//					AND t.id = deliveryHeader.sale_header_id
//			)
//		');
//		
//		$dataProvider->sort->defaultOrder = 'customer.company';
//		
//		return $dataProvider;
//	}
        
        public function searchByDelivery()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = 'EXISTS (
			'. SqlViewGenerator::saleQuantityRemaining() .'
			WHERE t.id = s.sale_header_id
			HAVING quantity_sold > 0
		)';

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);
		
		
		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}
	
	public function searchBySaleReturn()
	{
		$dataProvider = $this->search();

		$dataProvider->criteria->compare('t.is_inactive', 0);	//select active purchase header
		$dataProvider->criteria->addCondition('
			NOT EXISTS (
				SELECT saleReturnHeader.sale_header_id 
				FROM '. SaleReturnHeader::model()->tableName(). ' AS saleReturnHeader
				WHERE saleReturnHeader.is_inactive = 0
					AND t.id = saleReturnHeader.sale_header_id
			)
		');
		
		$dataProvider->sort->defaultOrder = 'customer.company';
		return $dataProvider;
	}
}