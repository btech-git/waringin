<?php

class PressHeader extends PressHeaderBase
{
	const CN_CONSTANT = 'PRS';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getTotalWeightClassify()
	{
		$total = 0.00;

		foreach ($this->pressDetailClassifies as $detail)
			$total += $detail->weight;

		return $total;
	}
	
	public function getTotalWeight()
	{
		$total = 0.00;

		foreach ($this->pressDetailProducts as $detail)
			$total += $detail->weight;

		return $total;
	}
	
	public function getTotalQuantity()
	{
		$total = 0.00;

		foreach ($this->pressDetailProducts as $detail)
			$total += $detail->quantity;

		return $total;
	}
}