<?php

class PurchaseInvoiceDetail extends PurchaseInvoiceDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getTotal()
	{
		return $this->classifyDetail->weight * $this->unit_price;
	}
}