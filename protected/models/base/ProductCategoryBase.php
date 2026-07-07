<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $purchase_price
 * @property integer $unit_id
 * @property integer $is_inactive
 *
 * @property ClassifyWaste[] $classifyWastes
 * @property Product[] $products
 * @property Unit $unit
 * @property ProductSupplier[] $productSuppliers
 * @property PurchaseDetail[] $purchaseDetails
 * @property ReceiveDetail[] $receiveDetails
 */
class ProductCategoryBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_product_category';
	}

	public function rules()
	{
		return array(
			array('name, unit_id', 'required'),
			array('unit_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			array('purchase_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, name, purchase_price, unit_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'classifyWastes' => array(self::HAS_MANY, 'ClassifyWaste', 'product_category_id'),
			'products' => array(self::HAS_MANY, 'Product', 'product_category_id'),
			'unit' => array(self::BELONGS_TO, 'Unit', 'unit_id'),
			'productSuppliers' => array(self::HAS_MANY, 'ProductSupplier', 'product_category_id'),
			'purchaseDetails' => array(self::HAS_MANY, 'PurchaseDetail', 'product_category_id'),
			'receiveDetails' => array(self::HAS_MANY, 'ReceiveDetail', 'product_category_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'purchase_price' => 'Purchase Price',
			'unit_id' => 'Unit',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.purchase_price', $this->purchase_price, true);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
