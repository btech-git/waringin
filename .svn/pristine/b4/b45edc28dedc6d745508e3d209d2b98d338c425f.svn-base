<?php

class MaterialComponent extends CComponent
{
        public $item;		
	public $materials;	

	public function __construct($item, array $materials)
	{
		$this->item = $item;
		$this->materials = $materials;
	}

        public function validate()
	{
		$valid = $this->item->validate();
		if (!$valid)
			$this->item->addError('error', 'Header Error');
		else
		{
			
                        $valid = $valid && $this->validateDetailsCount();
                        if (!$valid)
                                $this->item->addError('error', 'Validate Details Error');
                        else
                        {
                                $valid = $valid && $this->validateDetailsUnique();
                                if (!$valid)
                                        $this->item->addError('error', 'Validate Unique Error');
                        }
		
			
			
		
		}
		
		if (count($this->materials) > 0)
		{
			foreach ($this->materials as $detail)
			{
				$fields = array('product_id');
				$valid = $valid && $detail->validate($fields);
			}
		}

		return $valid;
	}
	
	public function validateDetailsCount()
	{
		$valid = true;
		return $valid;
	}

	public function validateDetailsUnique()
	{
		$valid = true;
		
		$detailsCount = count($this->materials);
		for ($i = 0; $i < $detailsCount; $i++)
		{
			for ($j = $i; $j < $detailsCount; $j++)
			{
				if ($i === $j) continue;
				
				if ($this->materials[$i]->product_id === $this->materials[$j]->product_id)
				{
					$valid = false;
					$this->item->addError('error', 'Produk tidak boleh sama.');
					break;
				}
			}
		}

		return $valid;
	}
	
	public function flush()
	{

		
		
		$valid = $this->item->save(false);
		
		foreach ($this->materials as $detail)
		{
			if ($detail->isNewRecord)
			{
				$detail->item_id = $this->item->id;
				$valid = $valid && $detail->save(false);
			}
			else
			{
				$valid = $valid && $detail->save(false);
			}
		}

		return $valid;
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
			$this->item->addError('error', $e->getMessage());
		}

		return $valid;
	}
        
       public function addAllProducts($products)
	{
		$billOfMaterials = BillOfMaterial::model()->findAllByAttributes(
				array(
						'item_id' => $this->item->id
				));
		if($billOfMaterials)
		{
			$dbTransaction = Yii::app()->db->beginTransaction();
			try
			{
				foreach($billOfMaterials as $billOfMaterial)
					$billOfMaterial->delete();
				
				$dbTransaction->commit();
			}
			catch (Exception $e)
			{
				$dbTransaction->rollback();
				$this->item->addError('error', $e->getMessage());
			}
		}
		$i = 0;
		foreach($products as $product)
		{
			$i++;
			if($_POST['product_'.$product->id] == 1)
			{
				$billOfMaterial = new BillOfMaterial;
				$billOfMaterial->product_id = $product->id;
				$this->materials[] = $billOfMaterial;
			}
		}
	}
        
        

}
