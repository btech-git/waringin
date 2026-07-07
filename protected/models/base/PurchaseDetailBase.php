<?php

/**
 * @property integer $id
 * @property string $weight
 * @property string $unit_price
 * @property integer $product_category_id
 * @property integer $purchase_header_id
 * @property integer $is_inactive
 *
 * @property ProductCategory $productCategory
 * @property PurchaseHeader $purchaseHeader
 */
class PurchaseDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_purchase_detail';
	}

	public function rules()
	{
		return array(
			array('unit_price, product_category_id, purchase_header_id', 'required'),
			array('product_category_id, purchase_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>10),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, weight, unit_price, product_category_id, purchase_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productCategory' => array(self::BELONGS_TO, 'ProductCategory', 'product_category_id'),
			'purchaseHeader' => array(self::BELONGS_TO, 'PurchaseHeader', 'purchase_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'weight' => 'Weight',
			'unit_price' => 'Unit Price',
			'product_category_id' => 'Product Category',
			'purchase_header_id' => 'Purchase Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.product_category_id', $this->product_category_id);
		$criteria->compare('t.purchase_header_id', $this->purchase_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
