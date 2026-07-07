<?php

class SaleDetail extends SaleDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getTotal()
	{
		return $this->weight * $this->unit_price;
	}
        
//	public function getTotalWeight()
//	{
//		return $this->quantity * $this->weight;
//	}
}