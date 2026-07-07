<?php

class PurchaseInvoiceItem extends PurchaseInvoiceItemBase
{
	const CN_CONSTANT = 'LPBR';
	
	//custom attribute
	public $receiveId;
	public $rcCnOrdinal;
	public $rcCnMonth;
	public $rcCnYear;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getTotalPerItem($receiveDetailItemId)
	{
		$receiveDetail = ReceiveDetailItem::model()->findByPk($receiveDetailItemId);
		return CHtml::value($receiveDetail, 'total');
	}
	
	public function getTotalInvoice() {
		$total = 0.00;
		if ($this->receiveHeader != null && $this->receiveHeader->receiveDetailItems != null) {
			foreach ($this->receiveHeader->receiveDetailItems as $detail) {
				$total += $this->getTotalPerItem($detail->id);
			}
		}
		
		return $total;
	}
}