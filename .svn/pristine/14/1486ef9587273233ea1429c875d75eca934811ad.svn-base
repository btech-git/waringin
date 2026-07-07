<?php

class DepositHeader extends DepositHeaderBase
{
	const CN_CONSTANT = 'DPS';
        
        public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getTotalDeposit()
	{
		$total = 0.00;
		foreach ($this->depositDetails as $depositDetail)
		{
			$total += $depositDetail->amount;
		}
		
		return $total;
	}
}