<?php

class PurchaseInvoiceItemComponent extends CComponent {

    //sale invoice has no details

    public $header;

//	public $details;

    public function __construct($header/* , array $details */) {
        $this->header = $header;
//		$this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $receiveHeader = ReceiveHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($receiveHeader !== null)
            $this->header->setCodeNumber($receiveHeader->cn_ordinal, $receiveHeader->cn_month, $receiveHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

//	public function addDetail($id)
//	{		
//		$this->details = array();	//reset detail
//		
//		$deliveryHeader = DeliveryHeader::model()->findByPk($id);
//
//		foreach ($deliveryHeader->deliveryDetails as $deliveryDetail)
//		{
//			$detailsCount = $deliveryDetail->quantity;
//			
//			for ($i=1; $i<=$detailsCount; $i++ )
//			{
//				$detail = new ReceiveDetail();
//				$detail->product_id = $deliveryDetail->product_id;
//				$this->details[] = $detail;
//			}			
//		}
//	}
//		
//	public function removeDetailAt($index)
//	{
//		array_splice($this->details, $index, 1);
//	}

    public function validate() {
        $valid = $this->header->validate();

//		$valid = $this->validateDetailsCount() && $valid;
//		$valid = $this->validateDetailsUnique() && $valid;
//		if (count($this->details) > 0)
//		{
//			foreach ($this->details as $detail)
//			{
//				$fields = array('length', 'width', 'height', 'purchase_detail_id', 'weight');
//				$valid = $detail->validate($fields) && $valid;
//				
//				if ($detail->quantity > $detail->purchaseDetail->quantity)
//				{
//					$valid = FALSE;
//					$this->header->addError('error', 'Quantity terima lebih besar dari quantity order');
//				}
//			}
//		}
//		else
//			$valid = false;

        return $valid;
    }

//	public function validateDetailsCount()
//	{
//		$valid = true;
//		if (count($this->details) === 0)
//		{
//			$valid = false;
//			$this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
//		}
//		
//		return $valid;
//	}
//
//	public function validateDetailsUnique()
//	{
//		$valid = true;
//		
//		$detailsCount = count($this->details);
//		for ($i = 0; $i < $detailsCount; $i++)
//		{
//			for ($j = $i; $j < $detailsCount; $j++)
//			{
//				if ($i === $j) continue;
//				
//				if ($this->details[$i]->purchase_detail_id === $this->details[$j]->purchase_detail_id)
//				{
//					$valid = false;
//					$this->header->addError('error', 'Purchase Detail tidak boleh sama.');
//					break;
//				}
//			}
//		}
//
//		return $valid;
//	}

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

    public function flush() {

        $this->header->amount = $this->header->totalInvoice;
        $this->header->grand_total = $this->header->totalInvoice;
        $valid = $this->header->save(false);

//		foreach ($this->details as $detail)
//		{
//			if ($detail->isNewRecord)
//			{
//				if($categoryId == null || $categoryId != $detail->product->product_category_id)
//				{
//					$categoryId = $detail->product->product_category_id;
//					$serialNumber = $this->generateSerialNumber($categoryId);
//				}
//
//				$detail->serial_number = $serialNumber;
//				$serialNumber++;
//				
//				$detail->receive_header_id = $this->header->id;
//			}
//			
//			$valid = $detail->save(false) && $valid;
//			
//			if($valid)
//			{
//				for($i=0; $i<$detail->quantity; $i++)
//				{
//					$detail_item = new ReceiveDetailItem();
//					$detail_item->receive_detail_id = $detail->id;
//					$valid = $detail_item->save(false) && $valid;
//				}
//			}
//		}

        return $valid;
    }

}
