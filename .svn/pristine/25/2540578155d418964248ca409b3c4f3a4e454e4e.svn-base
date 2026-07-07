<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $is_inactive
 *
 * @property Item[] $items
 * @property Product[] $products
 * @property ProductCategory[] $productCategories
 * @property PurchaseDetailItem[] $purchaseDetailItems
 */
class UnitBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_unit';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'items' => array(self::HAS_MANY, 'Item', 'unit_id'),
			'products' => array(self::HAS_MANY, 'Product', 'unit_id'),
			'productCategories' => array(self::HAS_MANY, 'ProductCategory', 'unit_id'),
			'purchaseDetailItems' => array(self::HAS_MANY, 'PurchaseDetailItem', 'unit_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
