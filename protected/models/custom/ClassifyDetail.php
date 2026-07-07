<?php

class ClassifyDetail extends ClassifyDetailBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotal() {
//		$unitPrice = ($this->receiveDetail === null) ? 
//								0.00 : (
//						$this->receiveDetail->purchaseDetail === null) ? 
//								0.00 : $this->receiveDetail->purchaseDetail->unit_price;
//		
//		$unitPrice = $this->product->productCategory->purchase_price;

        $unitPrice = $this->getPriceByProductSupplier(CHtml::value($this, 'classifyHeader.receiveHeader.purchaseHeader.is_delivered'));

        return $this->weight * $unitPrice;
    }

    //used in purchase invoice (only?)
    public function getPriceByProductSupplier($isDelivered) {
		$purchaseDetail = PurchaseDetail::model()->findByAttributes(array(
			'product_category_id' => $this->product->product_category_id,
			'purchase_header_id' => $this->classifyHeader->receiveHeader->purchase_header_id
		));
		
		if ($purchaseDetail) {
			if ($this->product->is_shipping_fee && $isDelivered)
				return $purchaseDetail->unit_price + $purchaseDetail->purchaseHeader->supplier->fee_delivery;
			else
                return $purchaseDetail->unit_price;
		}
        else
            return 0;
    }

	public function getAdditionalSackWeight()
	{
		$sackWeight = 0.00;
		
		$sackWeight = $this->weight / $this->classifyHeader->totalWeightDetail * $this->classifyHeader->weight_sack;
		
		return $sackWeight;
	}
}