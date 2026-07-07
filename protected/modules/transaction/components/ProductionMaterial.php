<?php

class ProductionMaterial extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $productionMaterialHeader = ProductionMaterialHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($productionMaterialHeader !== null)
            $this->header->setCodeNumber($productionMaterialHeader->cn_ordinal, $productionMaterialHeader->cn_month, $productionMaterialHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($headerId) {

        $productionRequestDetails = ProductionRequestDetail::model()->findAllByAttributes(
                array('production_request_header_id' => $headerId)
        );

        foreach ($productionRequestDetails as $productionRequestDetail) {
            $detail = new ProductionMaterialDetail();
            $detail->production_request_detail_id = $productionRequestDetail->id;
            $this->details[] = $detail;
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
                $fields = array('quantity', 'production_request_detail_id', 'weight');
                $valid = $valid && $detail->validate($fields);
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

                if ($this->details[$i]->production_request_detail_id === $this->details[$j]->production_request_detail_id) {
                    $valid = false;
                    $this->header->addError('error', 'Purchase Detail Item tidak boleh sama.');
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
            $this->header->addError('error', $e->getMessage());
            $valid = false;
        }

        return $valid;
    }

    public function flush() {

        InventoryMaterial::model()->deleteAllByAttributes(array(
            'transaction_ordinal' => $this->header->cn_ordinal, 
            'transaction_month' => $this->header->cn_month, 
            'transaction_year' => $this->header->cn_year, 
            'transaction_type' => 2,
        ));

        $valid = $this->header->save(false);
        $skip = 0; //counter for skipping because zero quantity user input


        foreach ($this->details as $detail) {
            if ($detail->quantity <= 0) {
                $skip++;
                continue;
            }

            if ($detail->isNewRecord) {
                $detail->production_material_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            } else {
                if ((int) $detail->is_inactive === 1) {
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
			$inventory->transaction_type = 2;
			$inventory->transaction_subject ='production';
			$inventory->product_id = $detail->product_id;
			$inventory->admin_id = $this->header->admin_id;
			$inventory->date = $this->header->date;
			$inventory->weight_out = $detail->weight;
			$inventory->warehouse_id = 1;

			$valid = $valid && $inventory->save(false);

        }

        if ($skip == count($this->details)) {          //if all quantity is zero, error
            $this->header->addError('error', 'No Quantity Inserted');
            $valid = false;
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

    public function getTotal() {
        $total = 0.00;
        foreach ($this->details as $detail)
            $total += $detail->quantity;

        return $total;
    }

}
