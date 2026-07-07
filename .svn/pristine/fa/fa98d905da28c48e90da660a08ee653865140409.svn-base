<?php

class ProductionReceiveHeader extends ProductionReceiveHeaderBase
{
	const CN_CONSTANT = 'PRCV';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getTotalWeight() {
		$total = 0.00;
		
		foreach ($this->productionReceiveDetails as $detail)
			$total += $detail->weight;
		
		return $total;
	}
	
	public function getTotalQuantity() {
		$total = 0.00;
		
		foreach ($this->productionReceiveDetails as $detail)
			$total += $detail->quantity;
		
		return $total;
	}
	
}