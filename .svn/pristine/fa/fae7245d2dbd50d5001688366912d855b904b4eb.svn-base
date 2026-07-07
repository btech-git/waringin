<?php

class DeliveryHeader extends DeliveryHeaderBase
{
	const CN_CONSTANT = 'DLV';

	public $customerCompany;
	public $saleHeaderId;	
	public $saleHeaderCnOrdinal;
	public $saleHeaderCnMonth;
	public $saleHeaderCnYear;
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	

	public function getTotal() {
		$total = 0.00;
		foreach ($this->deliveryDetails as $detail)
			$total += $detail->quantity;
		
		return $total;
	}
        
        public function getSubTotal() {
		$total = 0.00;
		foreach ($this->deliveryDetails as $detail)
			$total += $detail->total;
		
		return $total;
	}
        
        public function searchBySaleInvoice()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = "t.id NOT IN (
                        SELECT delivery_header_id 
                        FROM " . SaleInvoice::model()->tableName() . "
                        WHERE is_inactive = 0)";

		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.sale_header_id',$this->sale_header_id);
		$criteria->compare('t.is_inactive', 0);

		//sale header filter
		$criteria->with = array(
			'saleHeader:resetScope' => array(
				'with' => array(
					'customer:resetScope',
				),
			),
		);
		
		$sort = new CSort;
		$sort->defaultOrder = 'customer.company';
		
		$criteria->compare('saleHeader.cn_ordinal', $this->saleHeaderCnOrdinal);
		$criteria->compare('saleHeader.cn_month', $this->saleHeaderCnMonth);
		$criteria->compare('saleHeader.cn_year', $this->saleHeaderCnYear);
		
		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
			'sort' => $sort
		));
	}
}