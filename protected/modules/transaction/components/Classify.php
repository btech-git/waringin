<?php

class Classify extends CComponent {

    public $header;
    public $details;
    public $wastes;

    public function __construct($header, array $details, array $wastes) {
        $this->header = $header;
        $this->details = $details;
        $this->wastes = $wastes;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $classifyHeader = ClassifyHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($classifyHeader !== null)
            $this->header->setCodeNumber($classifyHeader->cn_ordinal, $classifyHeader->cn_month, $classifyHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetails() {
        $products = Product::model()->findAll(array('order' => 't.product_category_id, t.id'));
        foreach ($products as $product) {
            $detail = new ClassifyDetail();
            $detail->product_id = $product->id;
            $this->details[] = $detail;
        }
    }

    public function addWastes() {
        $productWastes = ProductWaste::model()->findAll();
        foreach ($productWastes as $productWaste) {
            $detail = new ClassifyWaste();
            $detail->product_waste_id = $productWaste->id;
            $this->wastes[] = $detail;
        }
    }

    public function addDetailsByReceive($receiveHeaderId) {
        $receiveDetails = ReceiveDetail::model()->findAllByAttributes(array('receive_header_id' => $receiveHeaderId));

        $this->details = array();

        foreach ($receiveDetails as $receiveDetail) {
            foreach ($receiveDetail->productCategory->products as $product) {
                $detail = new ClassifyDetail();
                $detail->product_id = $product->id;
                $detail->receive_detail_id = $receiveDetail->id;
                $this->details[] = $detail;
            }
        }
    }

    public function addWastesByReceive($receiveHeaderId) {
        $receiveDetails = ReceiveDetail::model()->findAllByAttributes(array('receive_header_id' => $receiveHeaderId));

        $this->wastes = array();

        foreach ($receiveDetails as $receiveDetail) {

            $detail = new ClassifyWaste();
            $detail->receive_detail_id = $receiveDetail->id;
            $this->wastes[] = $detail;
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function validate() {
        $valid = $this->header->validate();

        $valid = $valid && $this->validateDetailsCount();
        $valid = $valid && $this->validateDetailsUnique();

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('weight');
                $valid = $valid && $detail->validate($fields);
            }
        }
        else
            $valid = false;

        if (count($this->wastes) > 0) {
            foreach ($this->wastes as $waste) {
                $fields = array('weight', 'product_waste_id');
                $valid = $valid && $waste->validate($fields);
            }
        }
        else
            $valid = false;

//        if (abs($this->getGrandTotal() + $this->header->weight_sack - $this->getTotalReceive()) > 0.0001) { //comparing float shouldn't use != operator. Use substraction value compared with accuracy level of 10^-x instead
//            $valid = false;
//            $this->header->addError('error', 'Total Sortir tidak sama dengan Total Penerimaan');
//        }

        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
//		commented because it's possible to save a classify with no detail (all is waste) causing error when updating
//		if (count($this->details) === 0)
//		{
//			$valid = false;
//			$this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
//		}

        if (count($this->wastes) === 0) {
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

                if ($this->details[$i]->product_id === $this->details[$j]->product_id) {
                    $valid = false;
                    $this->header->addError('error', 'Product tidak boleh sama.');
                    break;
                }
            }
        }

        $wastesCount = count($this->wastes);
        for ($i = 0; $i < $wastesCount; $i++) {
            for ($j = $i; $j < $wastesCount; $j++) {
                if ($i === $j)
                    continue;

                if ($this->wastes[$i]->product_waste_id === $this->wastes[$j]->product_waste_id) {
                    $valid = false;
                    $this->header->addError('error', 'Item Sampah tidak boleh sama.');
                    break;
                }
            }
        }

        return $valid;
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
        }

        return $valid;
    }

    public function flush() {
        
        InventoryMaterial::model()->deleteAllByAttributes(array(
            'transaction_ordinal' => $this->header->cn_ordinal, 
            'transaction_month' => $this->header->cn_month, 
            'transaction_year' => $this->header->cn_year, 
            'transaction_type' => 1,
        ));

        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            if ($detail->weight <= 0)
                continue;

            if ($detail->isNewRecord) {
                $detail->classify_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            } else {
                if ((int)$detail->is_inactive === 1) {
                    $detail->delete();
                    continue;
                }
                else
                    $valid = $valid && $detail->save(false);
            }
            
			$inventory = new InventoryMaterial();
			$inventory->transaction_ordinal = $this->header->cn_ordinal;
			$inventory->transaction_month = $this->header->cn_month;
			$inventory->transaction_year = $this->header->cn_year;
			$inventory->transaction_type = 1;
			$inventory->transaction_subject ='receive';
			$inventory->product_id = $detail->product_id;
			$inventory->admin_id = $this->header->admin_id;
			$inventory->date = $this->header->date;
			$inventory->weight_in = $detail->weight;
			$inventory->warehouse_id = 1;

			$valid = $valid && $inventory->save(false);

        }

        foreach ($this->wastes as $waste) {

            if ($waste->isNewRecord) {
                $waste->classify_header_id = $this->header->id;
                $valid = $valid && $waste->save(false);
            } else {
                if ((int)$waste->is_inactive === 1) {
                    $waste->delete();
                    continue;
                }
                else
                    $valid = $valid && $waste->save(false);
            }
        }

        return $valid;
    }

    public function getTotalPurchaseDetailWeight($productCategoryIdTop) {
        $total = 0.00;

        foreach ($this->details as $detail) {
            if (CHtml::value($detail, 'product.product_category_id') == $productCategoryIdTop)
                $total += $detail->weight;
        }

        return $total;
    }

    public function getTotalWeightDetailWaste() {
        $total = 0.00;

        foreach ($this->wastes as $waste)
            $total += $waste->weight;

        return $total;
    }

    public function getGrandTotal() {
        $total = 0.00;
        foreach ($this->details as $classifyDetail)
            $total += $classifyDetail->weight;

        $total += $this->getTotalWeightDetailWaste();

        return $total;
    }

    public function getTotalReceive() {
        return (empty($this->header->receiveHeader)) ? 0.00 : $this->header->receiveHeader->total;
    }

}
