<?php

class ProductCategory extends ProductCategoryBase
{
	public $productCategoryId;
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getProductCategoryTopId()
	{
		$productCategory = $this->getProductCategoryTop();
		
		return $productCategory->id;
	}
	
	public function getProductCategoryTopPurchasePrice()
	{
		$productCategory = $this->getProductCategoryTop();
		
		return $productCategory->purchase_price;
	}
	
	private function getProductCategoryTop()
	{
		$productCategory = $this;
		
		while ($productCategory->product_category_id !== null)
			$productCategory = $productCategory->productCategory;
		
		return $productCategory;
	}
	
	public function searchForAdmin()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.purchase_price', $this->purchase_price, true);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
			'pagination'=>array(
                'pageSize'=>50,
            ),
            'sort' => array(
                'defaultOrder' => 't.name ASC',
            )
		));
	}
}
