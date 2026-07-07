<?php

class SaleReturnDetail extends SaleReturnDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotal() {
        return $this->quantity * $this->saleDetail->unit_price;
    }

}