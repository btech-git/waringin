<?php

class Purchase extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function addDetails() 
    {
        $this->details = array();
            
        $productCategories = ProductCategory::model()->findAll(array('condition' => 't.is_inactive = 0'));
        
        foreach ($productCategories as $productCategory) {
            $detail = new PurchaseDetail();
            $detail->product_category_id = $productCategory->id;
            $this->details[] = $detail;
        }
    }
    
	public function updateUnitPrices()
	{
		foreach ($this->details as $detail) {
            $productSupplier = ProductSupplier::model()->findByAttributes(
                array(
                    'supplier_id' => $this->header->supplier_id,
                    'product_category_id' => $detail->product_category_id
                )
            );
            
            if ($productSupplier) 
                $detail->unit_price = $productSupplier->unit_price;
        }
	}

    public function generateCodeNumber($currentMonth, $currentYear) {
        $purchaseHeader = PurchaseHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($purchaseHeader !== null)
            $this->header->setCodeNumber($purchaseHeader->cn_ordinal, $purchaseHeader->cn_month, $purchaseHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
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
            $valid = $valid && $this->validateDetailsCount();
			
            if (!$valid)
                $this->header->addError('error', 'Validate Details Error');
            else {
                $valid = $valid && $this->validateDetailsUnique();
				
                if (!$valid)
                    $this->header->addError('error', 'Validate Unique Error');
            }
        }

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('weight', 'product_category_id');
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

    public function validateDetailsUnique() {
        $valid = true;

        $detailsCount = count($this->details);
        for ($i = 0; $i < $detailsCount; $i++) {
            for ($j = $i; $j < $detailsCount; $j++) {
                if ($i === $j)
                    continue;

                if ($this->details[$i]->product_category_id === $this->details[$j]->product_category_id) {
                    $valid = false;
                    $this->header->addError('error', 'Produk tidak boleh sama.');
                    break;
                }
            }
        }

        return $valid;
    }

    public function flush() {
        $this->header->is_material = 1;
        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
//            if ($detail->weight <= 0.00)
//                continue;
			
            if ($detail->isNewRecord) {
                $detail->purchase_header_id = $this->header->id;
				
                $valid = $valid && $detail->save(false);
            } else {
                if ($detail->is_inactive == 1 && !$this->header->receiveHeaders) {
                    $detail->delete();
                    continue;
                }
                else
                    $valid = $valid && $detail->save(false);
            }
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
                + $this->header->delivery_cost
                + $this->header->other_cost
                - $this->header->downpayment_1;
    }

    public function getTotalWeight() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->weight;

        return $total;
    }

}
