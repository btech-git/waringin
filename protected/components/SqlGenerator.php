<?php

class SqlGenerator extends CComponent {
    
    public static function inventoryStockMaterial() {
        $sql = "SELECT COALESCE(SUM(i.quantity_in - i.quantity_out), 0) 
				FROM " . InventoryMaterial::model()->tableName() . " i
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = i.product_id
				WHERE i.product_id = :product_id
                GROUP BY i.product_id";

        return $sql;
    }

}
