<?php

class ReceiveDetail extends ReceiveDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getPurchaseQuantityRemaining()
	{
		$sql = SqlViewGenerator::purchaseQuantityRemaining() . "
				WHERE p.id = :purchase_detail_id";
		
		$value = Yii::app()->db->createCommand($sql)->queryScalar(array(
			':purchase_detail_id' => $this->purchase_detail_id, 
		));
		
		return ($value === false) ? 0 : $value;
	}
}