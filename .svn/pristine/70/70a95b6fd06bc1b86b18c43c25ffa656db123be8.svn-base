<?php

class ProductionRequestHeader extends ProductionRequestHeaderBase
{
	const CN_CONSTANT = 'REQ';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	public function searchByProductionReceive()
	{
		$criteria = new CDbCriteria;
		
//		$criteria->condition = "EXISTS (
//			SELECT p.quantity - SUM(COALESCE(r.quantity, 0)) AS quantity_production
//			FROM " . ProductionRequestDetail::model()->tableName() . " p
//			LEFT OUTER JOIN ". Product::model()->tableName(). " product ON product.id = p.product_id
//			LEFT OUTER JOIN " . ProductionReceiveDetail::model()->tableName() . " r ON r.production_request_detail_id = p.id
//			WHERE t.id = p.production_request_header_id AND p.is_inactive = 0
//			GROUP BY p.id
//			HAVING quantity_production > 0
//		)";
		
	
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date_production', $this->date_production, true);
		$criteria->compare('t.date_request', $this->date_request, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

	
		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}
	
	public function getTotalWeight() {
		$total = 0.00;
		
		foreach ($this->productionRequestDetails as $detail)
			$total += $detail->weight;
		
		return $total;
	}
	
	public function getTotalQuantity() {
		$total = 0.00;
		
		foreach ($this->productionRequestDetails as $detail)
			$total += $detail->quantity;
		
		return $total;
	}
        
         public function searchByProductionMaterial()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = 'EXISTS (
			'. SqlViewGenerator::productionRequestQuantityRemaining() .'
			WHERE t.id = s.production_request_header_id
			HAVING quantity_sold > 0
		)';

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date_production', $this->date_production, true);
		$criteria->compare('t.date_request', $this->date_request, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);
		
		
		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}
	
}