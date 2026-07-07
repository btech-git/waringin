<?php

class Product extends ProductBase {

    public $productCategoryId;
    public $unit_price;

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchForAdmin() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.name', $this->name, true);
        $criteria->compare('t.description', $this->description, true);
        $criteria->compare('t.product_category_id', $this->product_category_id);
        $criteria->compare('t.unit_id', $this->unit_id);
        $criteria->compare('t.is_shipping_fee', $this->is_shipping_fee);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => 50,
            ),
            'sort' => array(
                'defaultOrder' => 't.product_category_id ASC, t.name ASC',
            )
        ));
    }

    public function getShippingFeeStatus() {
        return ($this->is_shipping_fee == 1) ? 'Include' : 'Exclude';
    }
    
    public function getInventoryStockMaterial() {
        $sql = SqlGenerator::inventoryStockMaterial();
        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(':product_id' => $this->id));

        return ($value === false) ? 0 : $value;
    }

}