<?php

class PurchaseHeader extends PurchaseHeaderBase
{
	const CN_CONSTANT_ITEM = 'PBBB';
	const CN_CONSTANT_PRODUCT = 'POBR';
	
	public $supplierCompany;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getSubTotal()
	{
		$total = 0.00;
		
		foreach ($this->purchaseDetails(array(
			'condition' => 'purchaseDetails.is_inactive = 0'
		)) as $purchaseDetail)
			$total += $purchaseDetail->total;
		
		return $total;
	}
	
	public function getGrandTotal()
	{
		return $this->subTotal 
			+ $this->delivery_cost 
			+ $this->other_cost 
			- $this->downpayment_1;
	}
	
	public function getSubTotalItem()
	{
		$total = 0.00;
		
		foreach ($this->purchaseDetailItems(array(
			'condition' => 'purchaseDetailItems.is_inactive = 0'
		)) as $detail)
			$total += $detail->total;
		
		return $total;
	}
	
	public function getGrandTotalitem()
	{
		return $this->subTotalItem 
			+ $this->delivery_cost 
			+ $this->other_cost 
			- $this->downpayment_1;
	}
	
	public function getRemainingTotal()
	{
		return $this->grandTotal - $this->downpayment_1;
	}
	
	public function getTotalWeight() 
	{
		$total = 0.00;
		
		foreach ($this->purchaseDetails(array(
			'condition' => 'purchaseDetails.is_inactive = 0'
		)) as $purchaseDetail)
			$total += $purchaseDetail->weight;
		
		return $total;
	}
	
	public function getTotalQuantity() {
		$total = 0.00;
		
		foreach ($this->purchaseDetailItems(array(
			'condition' => 'purchaseDetailItems.is_inactive = 0'
		)) as $detail)
			$total += $detail->quantity;
		
		return $total;
	}
	
	public function searchByReceive($flag = TRUE)
	{
		$dataProvider = $this->search();

//		$criteria->condition = 'EXISTS (
//			'. SqlViewGenerator::purchaseQuantityRemaining() .'
//			WHERE t.id = p.purchase_header_id 
//			HAVING quantity_purchased > 0
//		)';
		
		$dataProvider->criteria->compare('t.is_inactive', 0);	//select active purchase header
		$dataProvider->criteria->addCondition('
			NOT EXISTS (
				SELECT receiveHeader.purchase_header_id 
				FROM '. ReceiveHeader::model()->tableName(). ' AS receiveHeader
				WHERE receiveHeader.is_inactive = 0
					AND t.id = receiveHeader.purchase_header_id
			)
		');
		
		//flag = TRUE -> select purchase header with normal purchase detail, else select with purchase detail item
		if ($flag) {
			$dataProvider->criteria->addCondition('
				EXISTS (
					SELECT pd.purchase_header_id
					FROM '. PurchaseDetail::model()->tableName(). ' pd
					WHERE pd.purchase_header_id = t.id
				)
			');
		}
		else {
			$dataProvider->criteria->addCondition('
				EXISTS (
					SELECT pdi.purchase_header_id
					FROM '. PurchaseDetailItem::model()->tableName(). ' pdi
					WHERE pdi.purchase_header_id = t.id
				)
			');
		}
		
		$dataProvider->sort->defaultOrder = 'supplier.company';
		
		return $dataProvider;
	}
	
	public function searchByItemReceived($isNonTax = null)
	{
		//search purchase header which purchased quantity is not fully received yet
		$criteria = new CDbCriteria;
		
		$criteria->condition = "EXISTS (
			SELECT p.quantity - SUM(COALESCE(r.quantity, 0)) AS quantity_purchased
			FROM " . PurchaseDetail::model()->tableName() . " p
			
			LEFT OUTER JOIN ". PurchaseHeader::model()->tableName(). " ph ON ph.id = p.purchase_header_id
			LEFT OUTER JOIN ". ReceiveHeader::model()->tableName(). " rh ON rh.purchase_header_id = ph.id
			LEFT OUTER JOIN " . ReceiveDetail::model()->tableName() . " r ON r.receive_header_id = rh.id
				
			WHERE t.id = p.purchase_header_id AND p.is_inactive = 0
			GROUP BY p.id
			HAVING quantity_purchased > 0
		)";
		
		if ($isNonTax !== null)
		{
			$criteria->addCondition('t.is_non_tax = :is_non_tax');
			$criteria->params[':is_non_tax'] = intval($isNonTax);
		}

//		$criteria->compare('number', $this->number, true);
		$criteria->compare('cn_ordinal', $this->cn_ordinal, true);
		$criteria->compare('cn_month', $this->cn_month, true);
		$criteria->compare('cn_year', $this->cn_year, true);
		
		$criteria->compare('date', $this->date, true);
		$criteria->compare('supplier_id', $this->supplier_id);

		return new CActiveDataProvider($this, array(
				'criteria' => $criteria,
			));
	}
	
	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.downpayment_1', $this->downpayment_1, true);
		$criteria->compare('t.delivery_cost', $this->delivery_cost, true);
		$criteria->compare('t.other_cost', $this->other_cost, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.is_delivered', $this->is_delivered);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	public function searchPurchase()
	{
	
		$criteria = new CDbCriteria;
	
		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.downpayment_1', $this->downpayment_1, true);
		$criteria->compare('t.delivery_cost', $this->delivery_cost, true);
		$criteria->compare('t.other_cost', $this->other_cost, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_material', $this->is_material);
		$criteria->compare('t.is_delivered', $this->is_delivered);
		$criteria->compare('t.is_inactive', $this->is_inactive);
		
		$criteria->addCondition('t.is_material = 1');

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	public function searchPurchaseItem()
	{
	
		$criteria = new CDbCriteria;
	
		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.downpayment_1', $this->downpayment_1, true);
		$criteria->compare('t.delivery_cost', $this->delivery_cost, true);
		$criteria->compare('t.other_cost', $this->other_cost, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_material', $this->is_material);
		$criteria->compare('t.is_delivered', $this->is_delivered);
		$criteria->compare('t.is_inactive', $this->is_inactive);
		
		$criteria->addCondition('t.is_material = 0');

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}