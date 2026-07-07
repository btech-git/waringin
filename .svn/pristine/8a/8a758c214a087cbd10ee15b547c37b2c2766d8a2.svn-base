<?php

class ProductComponent extends CComponent
{
	public $product;
	public $productSupplier;

	public function __construct($product, array $productSupplier)
	{
		$this->product = $product;
		$this->productSupplier = $productSupplier;
	}

//	public function addProductSupplier($id)
//	{
//		$supplier = Supplier::model()->findByPk($id);
//
//		if ($supplier !== null)
//		{
//			$exist = false;
//			foreach ($this->productSupplier as $i => $detail)
//			{
//				if ($supplier->id === $detail->supplier_id)
//				{
//					$exist = true;
//					break;
//				}
//			}
//
//			if (!$exist)
//			{
//				$productSupplier = new ProductSupplier();
//				$productSupplier->supplier_id = $supplier->id;
//				$this->productSupplier[] = $productSupplier;
//			}
//		}
//	}

	public function removeDetailAt($index)
	{
		array_splice($this->productSupplier, $index, 1);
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
			$this->product->addError('error', $e->getMessage());
		}

		return $valid;
	}
	
	public function delete($dbConnection)
	{
		$dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = true;

			foreach ($this->productSupplier as $detail)
				$valid = $valid && $detail->delete();
			
			$valid = $valid && $this->product->delete();

			if ($valid)
				$dbTransaction->commit();
			else
				$dbTransaction->rollback();
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$valid = false;
		}

		return $valid;
	}

	public function validate()
	{
		$valid = $this->product->validate();
		if (!$valid)
			$this->product->addError('error', 'Header Error');
//		else
//		{
//			$valid = $valid && $this->validateDetailsCount();
//			if (!$valid)
//				$this->product->addError('error', 'Validate Details Error');
//			else
//			{
//				$valid = $valid && $this->validateDetailsUnique();
//				if (!$valid)
//					$this->product->addError('error', 'Validate Unique Error');
//				
////				$valid = $valid && $this->validateCreditLimit();
//			}
//		
//		}
//		if (count($this->productSupplier) > 0)
//		{
//			foreach ($this->productSupplier as $detail)
//			{
//				$fields = array('unit_price');
//				$valid = $valid && $detail->validate($fields);
//			}
//		}
//		else
//			$valid = false;

		return $valid;
	}
	
	public function validateDetailsCount()
	{
		$valid = true;
		if (count($this->productSupplier) === 0)
		{
			$valid = false;
			$this->product->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
		}
		
		return $valid;
	}

	public function validateDetailsUnique()
	{
		$valid = true;
		
		$detailsCount = count($this->productSupplier);
		for ($i = 0; $i < $detailsCount; $i++)
		{
			for ($j = $i; $j < $detailsCount; $j++)
			{
				if ($i === $j) continue;
				
				if ($this->productSupplier[$i]->supplier_id === $this->productSupplier[$j]->supplier_id)
				{
					$valid = false;
					$this->product->addError('error', 'Supplier tidak boleh sama.');
					break;
				}
			}
		}

		return $valid;
	}


	public function flush()
	{	
		$valid = $this->product->save(false);
		
//		foreach ($this->productSupplier as $detail)
//		{
//			if($detail->unit_price <= 0) continue;
//			if ($detail->isNewRecord)
//			{
//				$detail->product_id = $this->product->id;
//				$valid = $valid && $detail->save(false);
//			}
//			else
//			{
//					$valid = $valid && $detail->save(false);					
//			}			
//		}

		return $valid;
	}


}
