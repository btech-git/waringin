<?php

class ReceiveHeader extends ReceiveHeaderBase
{
	const CN_CONSTANT_PRODUCT = 'LPBB';
	const CN_CONSTANT_ITEM = 'LPBR';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchByClassify()
	{
		$criteria = new CDbCriteria;
		
		$criteria->addCondition('NOT EXISTS (
			SELECT rh.receive_header_id 
			FROM '. ClassifyHeader::model()->tableName().' rh
			WHERE rh.is_inactive = 0 AND t.id = rh.receive_header_id
		)');

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.purchase_header_id', $this->purchase_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	public function getTotal() {
		$total = 0.00;
		if (isset($this->receiveDetails) && $this->receiveDetails != NULL) {
			foreach ($this->receiveDetails as $detail)
				$total += $detail->weight;
		}
		else {
			$total = $this->getTotalItem();
		}
		
		return $total;
	}
	
	public function getTotalItem() {
		$total = 0.00;
		foreach ($this->receiveDetailItems as $detail)
			$total += $detail->quantity;
		
		return $total;
	}
	
	public function searchForPurchaseInvoiceItem() {
		$dataProvider = $this->search();
		
		$dataProvider->criteria->addCondition('
			NOT EXISTS (
				SELECT purchaseInvoiceItem.receive_header_id
				FROM '. PurchaseInvoiceItem::model()->tableName(). ' purchaseInvoiceItem
				WHERE purchaseInvoiceItem.is_inactive = 0  AND t.id = purchaseInvoiceItem.receive_header_id
			)
			AND t.is_material = 0
		');
		
		return $dataProvider;
	}
	
	public function searchReceive()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.manual_number', $this->manual_number, true);
		$criteria->compare('t.purchase_header_id', $this->purchase_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_material', $this->is_material);
		$criteria->compare('t.is_inactive', $this->is_inactive);
		
		$criteria->addCondition('t.is_material = 1');

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
		public function searchReceiveItem()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.manual_number', $this->manual_number, true);
		$criteria->compare('t.purchase_header_id', $this->purchase_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_material', $this->is_material);
		$criteria->compare('t.is_inactive', $this->is_inactive);
		
		$criteria->addCondition('t.is_material = 0');

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	
}