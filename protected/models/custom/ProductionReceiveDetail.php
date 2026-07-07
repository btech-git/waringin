<?php

class ProductionReceiveDetail extends ProductionReceiveDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getQuantityRequested($purchaseRequestHeaderId = null)
	{
		$sql = "SELECT productionRequest.quantity - COALESCE(productionReceive.quantity_receive, 0) AS quantity_ordered
				FROM
				(
					SELECT h.id, d.quantity, d.product_id
					FROM ".ProductionRequestHeader::model()->tableName()." h
					INNER JOIN ".ProductionRequestDetail::model()->tableName()." d ON h.id = d.production_request_header_id
					WHERE h.is_inactive = 0 AND d.is_inactive = 0
				) productionRequest
				LEFT OUTER JOIN
				(
					SELECT h.production_request_header_id, SUM(COALESCE(d.quantity, 0)) AS quantity_receive, d.production_request_detail_id
					FROM ".  ProductionReceiveHeader::model()->tableName()." h
					INNER JOIN ".ProductionReceiveDetail::model()->tableName()." d ON h.id = d.production_receive_header_id
					WHERE h.is_inactive = 0 AND d.is_inactive = 0
					GROUP BY h.production_request_header_id, d.production_request_detail_id
				) productionReceive
				ON productionRequest.id = productionReceive.production_request_header_id
				AND productionRequest.production_request_detail_id = productionReceive.production_request_detail_id
				WHERE productionRequest.id = :production_request_id AND productionRequest.product_id =:product_id 
				AND productionRequest.quantity - COALESCE(productionReceive.quantity_receive, 0) > 0";

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(':production_request_id' => $purchaseRequestHeaderId, ':product_id' => $this->productionRequestDetail->product_id));
		
		return ($value === false) ? 0 : $value;
	}
}