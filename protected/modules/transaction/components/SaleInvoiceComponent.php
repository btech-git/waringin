<?php

class SaleInvoiceComponent extends CComponent
{
    public $header;

    public function __construct($header)
    {
        $this->header = $header;
    }
    
    public function generateCodeNumber($currentMonth, $currentYear)
	{
		$saleInvoice = SaleInvoice::model()->find(array(
			'order' => 'id DESC',
		));
		
		if ($saleInvoice !== null)
			$this->header->setCodeNumber($saleInvoice->cn_ordinal, $saleInvoice->cn_month, $saleInvoice->cn_year);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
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

		return $valid;
	}
    
    public function save($dbConnection)
    {
        $dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate();
			if ($valid)
			{
				$valid = $valid && $this->flush();
				if ($valid)
					$dbTransaction->commit();
				else
				{
					$dbTransaction->rollback();
					$this->header->addError('error', 'Flush Error');
				}
					
			}
			else
			{
				$this->header->addError('error', 'Validate Error');
				$dbTransaction->rollback();
			}
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$this->header->addError('error', $e->getMessage());
			$valid = false;
		}

        return $valid;
    }
	
	public function delete($dbConnection)
	{
		$dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = true;

//			this component doesn't have details
//			foreach ($this->details as $detail)
//				$valid = $valid && $detail->delete();
			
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
}