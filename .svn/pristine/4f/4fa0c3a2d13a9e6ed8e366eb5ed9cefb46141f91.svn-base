<?php

class DeliveryDetail extends DeliveryDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getTotal()
	{
		return $this->quantity * $this->saleDetail->unit_price;
	}
        
        public function getSaleQuantityRemaining()
	{
		$sql = SqlViewGenerator::saleQuantityRemaining() . "
				WHERE s.id = :sale_detail_id";
		
		$value = Yii::app()->db->createCommand($sql)->queryScalar(array(
			':sale_detail_id' => $this->sale_detail_id, 
		));
		
		return ($value === false) ? 0 : $value;
	}
}