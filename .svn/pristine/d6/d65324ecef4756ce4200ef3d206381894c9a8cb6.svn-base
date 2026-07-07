<?php

class ProductionMaterialDetail extends ProductionMaterialDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
         public function getProductionRequestQuantityRemaining()
	{
		$sql = SqlViewGenerator::productionRequestQuantityRemaining() . "
				WHERE s.id = :production_request_detail_id";
		
		$value = Yii::app()->db->createCommand($sql)->queryScalar(array(
			':production_request_detail_id' => $this->production_request_detail_id, 
		));
		
		return ($value === false) ? 0 : $value;
	}
}