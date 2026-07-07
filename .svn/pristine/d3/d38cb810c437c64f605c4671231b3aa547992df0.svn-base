<?php

class Receive extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $receiveHeader = ReceiveHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($receiveHeader !== null)
            $this->header->setCodeNumber($receiveHeader->cn_ordinal, $receiveHeader->cn_month, $receiveHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail() {
        $productsCategory = ProductCategory::model()->findAll(array(
            'condition' => 'is_inactive = 0'
        ));
        foreach ($productsCategory as $productCategory) {

            $detail = new ReceiveDetail();
            $detail->product_category_id = $productCategory->id;
            $this->details[] = $detail;
        }
    }

    public function addDetailByPurchase($id) {
        $sql = SqlViewGenerator::purchaseQuantityRemaining() . "
				WHERE p.purchase_header_id = :purchase_header_id
				HAVING quantity_purchased > 0
				ORDER BY p.id";

        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, array(':purchase_header_id' => $id));

        $this->details = array();

        foreach ($resultSet as $row) {
            $detail = new ReceiveDetail();
            $detail->purchase_detail_id = $row['purchase_detail_id'];
            $this->details[] = $detail;
        }

//		$purchaseHeader = PurchaseHeader::model()->findByPk($id);
//		
//		foreach ($purchaseHeader->purchaseDetails as $row)
//		{
//			$detail = new ReceiveDetail();
//			$detail->purchase_detail_id = $row->id;
//			$this->details[] = $detail;
//		}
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
                $fields = array('weight', 'product_category_id');
                $valid = $valid && $detail->validate($fields);

//				if ($detail->weight > $detail->purchaseDetail->weight)
//				{
//					$valid = FALSE;
//					$this->header->addError('error', 'Weight terima lebih besar dari weight order');
//				}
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

//				if ($this->details[$i]->purchase_detail_id === $this->details[$j]->purchase_detail_id)
//				{
//					$valid = false;
//					$this->header->addError('error', 'Purchase Detail tidak boleh sama.');
//					break;
//				}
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
        $this->header->is_material = 1;
        $valid = $this->header->save(false);
        $skip = 0; //counter for skipping because zero quantity user input
        //delete previous inventory
//		Inventory::model()->deleteAllByAttributes(array(
//			'transaction_ordinal' => $this->header->cn_ordinal, 
//			'transaction_month' => $this->header->cn_month, 
//			'transaction_year' => $this->header->cn_year, 
//			'transaction_type' => 1,
//		));

        foreach ($this->details as $detail) {
            if ($detail->weight <= 0) {
                $skip++;
                continue;
            }

            if ($detail->isNewRecord) {
                $detail->receive_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            } else {
                if ((int) $detail->is_inactive === 1) {
                    $detail->delete();
                    continue;
                }
                else
                    $valid = $valid && $detail->save(false);
            }

            //add new inventory
//			if ((int)$detail->is_inactive === 0)
//			{
//				$inventory = new Inventory();
//				$inventory->transaction_ordinal = $this->header->cn_ordinal;
//				$inventory->transaction_month = $this->header->cn_month;
//				$inventory->transaction_year = $this->header->cn_year;
//				$inventory->transaction_type = 1;
//				$inventory->transaction_subject = $this->header->purchaseHeader->supplier->company;
//				$inventory->product_color_size_id = $detail->purchaseDetail->product_color_size_id;
//				$inventory->admin_id = $this->header->admin_id;
//				$inventory->date = $this->header->date;
//				$inventory->quantity_in = $detail->quantity;
//				$inventory->warehouse_id = $this->header->warehouse_id;
//
//				$valid = $valid && $inventory->save(false);
//			}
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

            //delete inventory
            $valid = $valid && Inventory::model()->deleteAllByAttributes(array(
                        'transaction_ordinal' => $this->header->cn_ordinal,
                        'transaction_month' => $this->header->cn_month,
                        'transaction_year' => $this->header->cn_year,
                        'transaction_type' => 1,
                    ));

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

    public function getPurchaseHeaderNumber($receive) {
        $cnOrdinal = $receive->receiveDetails[0]->purchaseDetail->purchaseHeader->cn_ordinal;
        $cnMonth = $receive->receiveDetails[0]->purchaseDetail->purchaseHeader->cn_month;
        $cnYear = $receive->receiveDetails[0]->purchaseDetail->purchaseHeader->cn_year;

        $purchase = new PurchaseHeader();
        $purchase->setCodeNumber($cnOrdinal, $cnMonth, $cnYear);
        $purchaseNumber = $purchase->getCodeNumber(PurchaseHeader::CN_CONSTANT);

        return $purchaseNumber;
    }

    public function getTotal() {
        $total = 0.00;
        foreach ($this->details as $detail)
            $total += $detail->weight;

        return $total;
    }

}
