<?php

class ProductionMaterialHeader extends ProductionMaterialHeaderBase
{
	const CN_CONSTANT = 'PMA';
        
        public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        
	public function getTotal() {
		$total = 0.00;
		foreach ($this->productionMaterialDetails as $detail)
			$total += $detail->quantity;
		
		return $total;
	}
}