<?php

class PurchaseInvoiceHeader extends PurchaseInvoiceHeaderBase {
    const CN_CONSTANT = 'PIBB';

    const PENDING = 0;
    const PAID = 1;

    const PENDING_LITERAL = 'Waiting for Payment';
    const PAID_LITERAL = 'Paid';

    //custom attribute
    public $purchaseOrderId;
    public $poCnOrdinal;
    public $poCnMonth;
    public $poCnYear;

    public function getPaidStatus() {
        return ($this->is_paid) ? self::PAID_LITERAL : self::PENDING_LITERAL;
    }

    static function model($className = __CLASS__) {
        return parent::model($className);
    }

    //overridden method to add cn_manual
    public function setCodeNumber($cnOrdinal, $cnMonth, $cnYear) {
        $this->cn_ordinal = $cnOrdinal;
        $this->cn_manual = $this->cn_ordinal + 366;
        $this->cn_month = $cnMonth;
        $this->cn_year = $cnYear;
    }

    //overridden method to add cn_manual
    public function getCodeNumber($cnConstant = '') {
        $arr = array('I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII');
        $month = $this->cn_month ? $this->cn_month - 1 : 0;

        return sprintf('%04d/%04d/%s/%s/%02d', $this->cn_ordinal, $this->cn_manual, $cnConstant, $arr[$month], $this->cn_year);
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $model = PurchaseInvoice::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($model !== null)
            $this->setCodeNumber($model->cn_ordinal, $model->cn_month, $model->cn_year);

        $this->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function getTotalClassify() {
        $total = 0;

        if (isset($this->classifyHeader)) {
            if (isset($this->classifyHeader->classifyDetails)) {
                foreach ($this->classifyHeader->classifyDetails as $classifyDetail)
                    $total += $classifyDetail->getTotal();
            }
        }

        return $total;
    }

    public function getTotalClassifyByUpdate() {
        $categoryIds = array();
        $total = 0;

        foreach ($this->purchaseInvoiceDetails as $purchaseInvoiceDetail) {
            if (!in_array($purchaseInvoiceDetail->classifyDetail->product->product_category_id, $categoryIds)) {
                $total += $this->getSubTotalPurchaseDetailByUpdate($purchaseInvoiceDetail->classifyDetail->product->product_category_id);
                $categoryIds[] = $purchaseInvoiceDetail->classifyDetail->product->product_category_id;
            }
        }

        return $total;
    }

    public function getTotalWaste() {
        return (empty($this->classifyHeader)) ? 0.00 : $this->classifyHeader->totalWeightDetailWaste;
    }

    public function getTotalWeight() {
        $total = 0.00;

        foreach ($this->purchaseInvoiceDetails as $detail)
            $total += CHtml::value($detail, 'classifyDetail.weight');

        $total += $this->getTotalWaste();

        return $total;
    }

    public function getSubTotal() {
        return $this->getTotalClassify()
                + CHtml::value($this, 'classifyHeader.receiveHeader.purchaseHeader.delivery_cost')
                + CHtml::value($this, 'miscellaneous_fee');
    }

    public function getSubTotalByUpdate() {
        return $this->getTotalClassifyByUpdate()
                + CHtml::value($this, 'classifyHeader.receiveHeader.purchaseHeader.delivery_cost')
                + CHtml::value($this, 'miscellaneous_fee');
    }

    public function getGrandTotal() {
        return $this->getSubTotal()
                - CHtml::value($this, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1')
                - CHtml::value($this, 'downpayment_2');
    }

    public function getGrandTotalByUpdate() {
        return $this->getSubTotalByUpdate()
                - CHtml::value($this, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1')
                - CHtml::value($this, 'downpayment_2');
    }

    public function getGrandTotalByUpdateForSupplierInvoice() {
        return
                CHtml::value($this, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1')
                + CHtml::value($this, 'downpayment_2')
                - $this->getTotalClassifyByUpdate()
                - CHtml::value($this, 'classifyHeader.receiveHeader.purchaseHeader.delivery_cost')
                - CHtml::value($this, 'miscellaneous_fee');
    }

    public function getSubTotalPurchaseDetail($productCategoryIdTop) {
        $total = 0.00;

        foreach ($this->classifyHeader->classifyDetails as $detail) {
            if (CHtml::value($detail, 'product.product_category_id') == $productCategoryIdTop)
                $total += $detail->getTotal();
        }

        return $total;
    }

    public function getSubTotalPurchaseDetailByUpdate($productCategoryIdTop) {
        $total = 0.00;

        foreach ($this->purchaseInvoiceDetails as $detail) {
            if (CHtml::value($detail, 'classifyDetail.product.product_category_id') == $productCategoryIdTop)
                $total = $this->classifyHeader->getTotalProductPlusSackWeight($productCategoryIdTop) * $detail->unit_price;
        }

        return $total;
    }

    public function searchBySupplierInvoice() {
        $criteria = new CDbCriteria;

        $criteria->condition = "t.id NOT IN (
								SELECT purchase_invoice_header_id 
								FROM " . SupplierInvoice::model()->tableName() . "
								WHERE is_inactive = 0) 
								AND is_extra_paid = 1
								";
        $criteria->compare('t.is_inactive', 0);

        return new CActiveDataProvider(get_class($this), array(
                    'criteria' => $criteria,
                ));
    }

    public function searchForAdmin() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('t.due_date', $this->due_date, true);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.miscellaneous_fee', $this->miscellaneous_fee, true);
        $criteria->compare('t.classify_header_id', $this->classify_header_id);
        $criteria->compare('t.is_paid', $this->is_paid);
        $criteria->compare('t.is_extra_paid', $this->is_extra_paid);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => 25,
			),
		));
    }

}