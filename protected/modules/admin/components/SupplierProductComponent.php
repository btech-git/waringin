<?php

class SupplierProductComponent extends CComponent
{
	public $header;
	public $details;

	public function __construct($header, array $details)
	{
		$this->header = $header;
		$this->details = $details;
	}

	public function addProductCategories()
	{
		$productCategories = ProductCategory::model()->findAll();

		if ($productCategories !== null)
		{
			foreach ($productCategories as $productCategory) {
				$productSupplier = new ProductSupplier();
				$productSupplier->product_category_id = $productCategory->id;
				$this->details[] = $productSupplier;
			}
		}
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
	
	public function delete($dbConnection)
	{
		$dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = true;

			foreach ($this->productSupplier as $detail)
				$valid = $valid && $detail->delete();
			
			$valid = $valid && $this->header->delete();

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
		$valid = $this->header->validate();
		
		if (!$valid)
			$this->header->addError('error', 'Header Error');
		
		return $valid;
	}
	
	public function flush()
	{
		$valid = $this->header->save(false);
        
		ProductSupplier::model()->deleteAllByAttributes(array(
			'supplier_id' => $this->header->id, 
		));
        
		foreach ($this->details as $detail)
		{
			$productSupplier = new ProductSupplier();
			$productSupplier->supplier_id = $this->header->id;
			$productSupplier->product_category_id = $detail->product_category_id;
			$productSupplier->unit_price = $detail->unit_price;

			$valid = $valid && $productSupplier->save(false);
		}

		return $valid;
	}
}
