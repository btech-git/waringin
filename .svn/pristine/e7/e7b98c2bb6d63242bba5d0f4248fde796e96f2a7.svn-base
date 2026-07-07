<?php

class PurchaseInvoice extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $purchaseInvoiceHeader = PurchaseInvoiceHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($purchaseInvoiceHeader !== null)
            $this->header->setCodeNumber($purchaseInvoiceHeader->cn_ordinal, $purchaseInvoiceHeader->cn_month, $purchaseInvoiceHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetails($id) {
        $this->details = array();

        $classifyHeader = ClassifyHeader::model()->findByPk($id);

        if ($classifyHeader !== null) {
            $exist = false;
            foreach ($classifyHeader->classifyDetails as $classifyDetail) {
                $detail = new PurchaseInvoiceDetail();
                $detail->classify_detail_id = $classifyDetail->id;
                $detail->unit_price = $classifyDetail->getPriceByProductSupplier($classifyDetail->classifyHeader->receiveHeader->purchaseHeader->is_delivered);

                $this->details[] = $detail;
            }
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && $this->flush();

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
            $this->header->addError('error', $e->getMessage());
        }

        return $valid;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;

            foreach ($this->details as $detail)
                $valid = $valid && $detail->delete();

            $valid = $valid && $this->header->delete();

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function validate() {
        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');
        else {
//			$valid = $valid && $this->validateDetailsCount();
//			if (!$valid)
//				$this->header->addError('error', 'Validate Details Error');
//			else
//			{
//				$valid = $valid && $this->validateDetailsUnique();
//				if (!$valid)
//					$this->header->addError('error', 'Validate Unique Error');
//
////				$valid = $valid && $this->validateCreditLimit();
//			}
        }

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $temp = $detail->unit_price;

                $fields = array('unit_price', 'classify_detail_id');
                $valid = $valid && $detail->validate($fields);
                if (!$valid)
                    $this->header->addError('error', 'Validate Details Error');
            }
        }
        else
            $valid = false;

        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

//	public function validateDetailsUnique()
//	{
//		$valid = true;
//
//		$detailsCount = count($this->details);
//		for ($i = 0; $i < $detailsCount; $i++)
//		{
//			for ($j = $i; $j < $detailsCount; $j++)
//			{
//				if ($i === $j)
//					continue;
//
//				if ($this->details[$i]->product_category_id === $this->details[$j]->product_category_id)
//				{
//					$valid = false;
//					$this->header->addError('error', 'Produk tidak boleh sama.');
//					break;
//				}
//			}
//		}
//
//		return $valid;
//	}



    public function flush() {
        if ($this->grandTotal < 0) {
            $this->header->is_paid = 1;
            $this->header->is_extra_paid = 1;
        } else if ($this->grandTotal == 0) {
            $this->header->is_paid = 1;
        } else {
            $this->header->is_paid = 0;
            $this->header->is_extra_paid = 0;
        }

        $this->header->classify_total_amount = $this->header->totalClassify;
        $this->header->sub_total = $this->getSubTotalMiscellaneous();
        $this->header->downpayment_1 = $this->header->classifyHeader->receiveHeader->purchaseHeader->downpayment_1;
        $this->header->grand_total = $this->getGrandTotal();

        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {

            if ($detail->isNewRecord) {
                $detail->purchase_invoice_header_id = $this->header->id;
            }
            $valid = $valid && $detail->save(false);
        }

        return $valid;
    }

    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->total;

        return $total;
    }

    public function getGrandTotal() {
        return $this->subTotal
                + $this->header->miscellaneous_fee
                - CHtml::value($this->header, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1')
                - CHtml::value($this->header, 'downpayment_2');
    }

    public function getSubTotalMiscellaneous() {
        return $this->subTotal + $this->header->miscellaneous_fee;
    }

    public function getSubTotalPurchaseDetail($productCategoryIdTop) {
        $total = 0.00;

        foreach ($this->header->classifyHeader->classifyDetails as $detail) {
            if (CHtml::value($detail, 'product.product_category_id') == $productCategoryIdTop)
                $total += $detail->getTotal();
        }

        return $total;
    }

    public function getTotalWeight() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += CHtml::value($detail, 'classifyDetail.weight');

        $total += $this->header->getTotalWaste();

        return $total;
    }

    public function getSubTotalPurchaseDetailByUpdate($productCategoryIdTop) {
        $total = 0.00;

        foreach ($this->details as $detail) {
            if (CHtml::value($detail, 'classifyDetail.product.product_category_id') == $productCategoryIdTop)
                $total = $this->header->classifyHeader->getTotalProductPlusSackWeight($productCategoryIdTop) * $detail->unit_price;
        }

        return $total;
    }

    public function getTotalClassifyByUpdate() {
        $categoryIds = array();
        $total = 0;

        foreach ($this->details as $detail) {
            if (!in_array($detail->classifyDetail->product->product_category_id, $categoryIds)) {
                $total += $this->getSubTotalPurchaseDetailByUpdate($detail->classifyDetail->product->product_category_id);
                $categoryIds[] = $detail->classifyDetail->product->product_category_id;
            }
        }

        return $total;
    }

    public function getSubTotalByUpdate() {
        return $this->getTotalClassifyByUpdate()
                + CHtml::value($this->header, 'classifyHeader.receiveHeader.purchaseHeader.delivery_cost')
                + CHtml::value($this->header, 'miscellaneous_fee');
    }

    public function getGrandTotalByUpdate() {
        return $this->getSubTotalByUpdate()
                - CHtml::value($this->header, 'classifyHeader.receiveHeader.purchaseHeader.downpayment_1')
                - CHtml::value($this->header, 'downpayment_2');
    }

}
