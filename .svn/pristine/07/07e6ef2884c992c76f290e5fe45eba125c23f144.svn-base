<?php

class ProductionReceive extends CComponent
{
	public $header;
	public $details;

	public function __construct($header, array $details)
	{
		$this->header = $header;
		$this->details = $details;
	}

	public function generateCodeNumber($currentMonth, $currentYear)
	{
		$productionReceiveHeader = ProductionReceiveHeader::model()->find(array(
			'order' => 'cn_month DESC, cn_ordinal DESC',
			'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
			'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
		));
		
		if ($productionReceiveHeader !== null)
			$this->header->setCodeNumber($productionReceiveHeader->cn_ordinal, $productionReceiveHeader->cn_month, $productionReceiveHeader->cn_year);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}

	public function addDetail($id)
	{

		$item = Item::model()->findByPk($id);
		
		if ($item !== NULL) {
			$exist = FALSE;
			
//			foreach ($this->details as $detail) {
//				if ($detail->product_id === $productId) {
//					$this->header->addError('error', 'Item has already been selected.');
//					$exist = TRUE;
//					break;
//				}
//			}
			
			if (!$exist) {
				$detail = new ProductionReceiveDetail();
				$detail->item_id = $item->id;
				$this->details[] = $detail;
			}
		}
	
		
		$productionRequestDetails = ProductionRequestDetail::model()->findAllByAttributes(array('production_request_header_id' => $id));
		
		foreach($productionRequestDetails as $productionRequestDetail)
		{
			
                        $billOfMaterial = BillOfMaterial::model()->findByAttributes(array('product_id' => $productionRequestDetail->product_id));                      
                        
                        if($billOfMaterial)
                        {
                            $exist = false;
                            foreach ($this->details as $i => $detail)
                            {
                                    if ($billOfMaterial->item_id === $detail->item_id)
                                    {
                                            $exist = true;
                                            break;
                                    }
                            }

                            if (!$exist)
                            {
                                 $detail = new ProductionReceiveDetail();
                                 $detail->item_id = $billOfMaterial->item_id;
                                 $this->details[] = $detail;
                            }
                        }
                        
                  
		}
	}

	public function removeDetailAt($index)
	{
		array_splice($this->details, $index, 1);
	}

	public function save($dbConnection)
	{
		$dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate() && $this->flush();
			if ($valid)
				$dbTransaction->commit();
			else
				$dbTransaction->rollback();
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$valid = false;
			$this->header->addError('error', $e->getMessage());
		}

		return $valid;
	}

	public function validate()
	{
		$valid = $this->header->validate();
		if (!$valid)
			$this->header->addError('error', 'Header Error');
		
		$valid = $this->validateDetailsCount() && $valid;
		if (!$valid)
			$this->header->addError('error', 'Details Count Error');

		if (count($this->details) > 0)
		{
			foreach ($this->details as $detail)
			{
				$fields = array('quantity', 'weight', 'production_request_detail_id');
				$valid = $detail->validate($fields) && $valid;
				if (!$valid)
					$this->header->addError('error', 'Details Error');
			}
		}
		else
			$valid = false;
		
		return $valid;
	}
	
	public function validateDetailsCount()
	{
		$valid = true;
		if (count($this->details) === 0)
		{
			$valid = false;
			$this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
		}
		
		return $valid;
	}
	
	public function flush()
	{
		$valid = $this->header->save(false);
		foreach ($this->details as $detail)
		{
			if ($detail->quantity <= 0) continue;
			
			if ($detail->isNewRecord)
				$detail->production_receive_header_id = $this->header->id;
			
			$valid = $detail->save(false) && $valid;
		}

		return $valid;
	}
	
	public function getTotalWeight() {
		$total = 0.00;
		
		foreach ($this->details as $detail)
			$total += $detail->weight;
		
		return $total;
	}
	
	public function getTotalQuantity() {
		$total = 0.00;
		
		foreach ($this->details as $detail)
			$total += $detail->quantity;
		
		return $total;
	}

	
}
