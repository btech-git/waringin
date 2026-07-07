<?php

class ReceiveDetailItem extends ReceiveDetailItemBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getTotal()
	{
		$total = 0.00;
		$total = $this->quantity * $this->purchaseDetailItem->unit_price;
		return $total;
	}
}