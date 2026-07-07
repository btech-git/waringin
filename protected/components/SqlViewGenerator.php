<?php

class SqlViewGenerator extends CComponent {

    public static function purchaseQuantityRemaining() {
        $sql = "SELECT p.weight - COALESCE(receive.weight, 0) AS quantity_purchased, p.id AS purchase_detail_id
				FROM " . PurchaseDetail::model()->tableName() . " p
				LEFT OUTER JOIN
				(
					SELECT purchase_detail_id, SUM(weight) AS weight
					FROM " . ReceiveDetail::model()->tableName() . "
					GROUP BY purchase_detail_id
				) receive
				ON p.id = receive.purchase_detail_id";

        return $sql;
    }

    public static function saleQuantityRemaining() {
        $sql = "SELECT s.quantity - COALESCE(delivery.quantity, 0) AS quantity_sold, s.id AS sale_detail_id
				FROM " . SaleDetail::model()->tableName() . " s
				LEFT OUTER JOIN
				(
					SELECT sale_detail_id, SUM(quantity) AS quantity
					FROM " . DeliveryDetail::model()->tableName() . "
					GROUP BY sale_detail_id
				) delivery
				ON s.id = delivery.sale_detail_id";

        return $sql;
    }

    public static function productionRequestQuantityRemaining() {
        $sql = "SELECT s.quantity - COALESCE(productionMaterial.quantity, 0) AS quantity_sold, s.id AS production_request_detail_id
				FROM " . ProductionRequestDetail::model()->tableName() . " s
				LEFT OUTER JOIN
				(
					SELECT production_request_detail_id, SUM(quantity) AS quantity
					FROM " . ProductionMaterialDetail::model()->tableName() . "
					GROUP BY production_request_detail_id
				) productionMaterial
				ON s.id = productionMaterial.production_request_detail_id";

        return $sql;
    }

    public static function localStockFinishedGoods() {
        $sql = "SELECT COALESCE(SUM(quantity_in) - SUM(quantity_out), 0) 
				FROM " . InventoryFinishedGoods::model()->tableName() . " 
				WHERE item_id = :item_id AND warehouse_id = :warehouse_id";

        return $sql;
    }

    public static function quantityProductionRequest() {
        $sql = "SELECT productionRequest.quantity - COALESCE(productionReceive.quantity, 0) AS quantity_ordered, productionRequest.product_id, productionRequest.production_request_detail_id
				FROM
				(
					SELECT ph.id, pd.quantity, pd.product_id, pd.id AS production_request_detail_id
					FROM tblwp_production_request_header ph
					INNER JOIN tblwp_production_request_detail pd ON ph.id = pd.production_request_header_id
					WHERE ph.is_inactive = 0 AND pd.is_inactive = 0
				) productionRequest
				LEFT OUTER JOIN
				(
					SELECT rh.production_request_header_id, SUM(COALESCE(rd.quantity, 0)) AS quantity, rd.production_request_detail_id
					FROM tblwp_production_receive_header rh
					INNER JOIN tblwp_production_receive_detail rd ON rh.id = rd.production_receive_header_id
					WHERE rh.is_inactive = 0 AND rd.is_inactive = 0
					GROUP BY rh.production_request_header_id, rd.production_receive_header_id
				) productionReceive
				ON productionRequest.id = productionReceive.production_request_header_id
				AND productionRequest.production_request_detail_id = productionReceive.production_request_detail_id";

        return $sql;
    }

}