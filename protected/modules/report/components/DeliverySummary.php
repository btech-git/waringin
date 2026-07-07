<?php

class DeliverySummary extends CComponent
{
	public $dataProvider;
	
	public function __construct($dataProvider)
	{
		$this->dataProvider = $dataProvider;
	}
	
	public function setupLoading()
	{
//		$this->dataProvider->criteria->with = array(
//			'saleDetails'=>array(
//				'with'=>array('productColorSize:resetScope' =>array(
//					'with' => array('productColor:resetScope' => array(
//						'with' => array('product:resetScope')
//					))
//				)),
//			),
//		);
	}
	
	public function setupPaging($pageSize, $currentPage)
	{
		$pageSize = (empty($pageSize)) ? 10 : $pageSize;
		$pageSize = ($pageSize <= 0) ? 1 : $pageSize;
		$this->dataProvider->pagination->pageSize = $pageSize;
		
		$currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
		$this->dataProvider->pagination->currentPage = $currentPage;
	}
	
	public function setupSorting()
	{
		$this->dataProvider->sort->attributes = array('t.date');
		$this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
	}
	
	public function setupFilter($startDate, $endDate)
	{
		$startDate = (empty($startDate)) ? date('Y-m-d') : $startDate;
		$endDate = (empty($endDate)) ? date('Y-m-d') : $endDate;
		$this->dataProvider->criteria->addBetweenCondition('date', $startDate, $endDate);
	}
	public function getTotal() {
		$total = 0.00;
		foreach ($this->deliveryDetails as $detail)
			$total += $detail->quantity;
		
		return $total;
	}
        
        public function getSubTotal() {
		$total = 0.00;
		foreach ($this->deliveryDetails as $detail)
			$total += $detail->total;
		
		return $total;
	}
}

