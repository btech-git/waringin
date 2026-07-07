<?php

class ExpenseHeader extends ExpenseHeaderBase
{
	const CN_CONSTANT = 'EXP';
    
        public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getTotalExpense()
	{
		$total = 0.00;
		foreach ($this->expenseDetails as $expenseDetail)
		{
			$total += $expenseDetail->amount;
		}
		
		return $total;
	}
}