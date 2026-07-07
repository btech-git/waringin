<?php

class ClassifyHeader extends ClassifyHeaderBase {
    const CN_CONSTANT = 'LHSB';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchForPurchaseInvoice() {
        $dataProvider = $this->search();

        $dataProvider->criteria->addCondition('
            t.id NOT IN (
                SELECT pih.classify_header_id
                FROM tblwp_purchase_invoice_header pih
                WHERE pih.is_inactive = 0
            )
        ');

        return $dataProvider;
    }

    public function searchForPress() {
        $dataProvider = $this->search();

        $dataProvider->criteria->addCondition('
            t.id NOT IN (
                SELECT ph.classify_header_id
                FROM tblwp_press_header ph
                WHERE ph.is_inactive = 0
            )
        ');

        return $dataProvider;
    }

    public function getTotalWeightDetail() {
        $total = 0.00;

        foreach ($this->classifyDetails as $classifyDetail)
            $total += $classifyDetail->weight;

        return $total;
    }

    public function getTotalPurchaseDetailWeight($productCategoryId) {
        $total = 0.00;

        foreach ($this->classifyDetails as $detail) {
            if (CHtml::value($detail, 'product.product_category_id') == $productCategoryId)
                $total += $detail->weight;
        }

        return $total;
    }

    public function getPurchaseDetailSackWeight($productCategoryIdTop) {
        $sackWeight = $this->totalWeightDetail + $this->weight_sack;
        $purchaseDetailSackWeight = $this->getTotalPurchaseDetailWeight($productCategoryIdTop) / $sackWeight * $this->weight_sack;

        return $purchaseDetailSackWeight;
    }

    public function getTotalProductPlusSackWeight($productCategoryIdTop) {
        return $this->getTotalPurchaseDetailWeight($productCategoryIdTop) + $this->getPurchaseDetailSackWeight($productCategoryIdTop);
    }

    public function getTotalWeightDetailWaste() {
        $total = 0.00;

        foreach ($this->classifyWastes as $waste)
            $total += $waste->weight;

        return $total;
    }

//    public function getPurchaseWasteSackWeight() {
//        $sackWeight = $this->totalWeightDetail + $this->weight_sack;
//        $purchaseWasteSackWeight = $this->getTotalWeightDetailWaste() / $sackWeight * $this->weight_sack;
//
//        return $purchaseWasteSackWeight;
//    }
//
//    public function getTotalWastePlusSackWeight() {
//        return $this->totalWeightDetailWaste + $this->purchaseWasteSackWeight;
//    }
//
    public function getGrandTotalWeightWithSack() {
        return $this->totalWeightDetail + $this->totalWeightDetailWaste + $this->weight_sack;
    }

    public function getGrandTotal() {

        $total = $this->getTotalWeightDetail() + $this->getTotalWeightDetailWaste();

        return $total;
    }

    public function getTotalReceive() {
        return (empty($this->receiveHeader)) ? 0.00 : $this->receiveHeader->total;
    }

}