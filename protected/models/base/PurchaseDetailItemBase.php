<?php

/**
 * @property integer $id
 * @property string $product_name
 * @property integer $quantity
 * @property string $unit_price
 * @property integer $purchase_header_id
 * @property integer $unit_id
 * @property integer $is_inactive
 *
 * @property Unit $unit
 * @property PurchaseHeader $purchaseHeader
 * @property ReceiveDetailItem[] $receiveDetailItems
 */
class PurchaseDetailItemBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_purchase_detail_item';
	}

	public function rules()
	{
		return array(
			array('product_name, purchase_header_id, unit_id', 'required'),
			array('quantity, purchase_header_id, unit_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('product_name', 'length', 'max'=>100),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, product_name, quantity, unit_price, purchase_header_id, unit_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'unit' => array(self::BELONGS_TO, 'Unit', 'unit_id'),
			'purchaseHeader' => array(self::BELONGS_TO, 'PurchaseHeader', 'purchase_header_id'),
			'receiveDetailItems' => array(self::HAS_MANY, 'ReceiveDetailItem', 'purchase_detail_item_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'product_name' => 'Product Name',
			'quantity' => 'Quantity',
			'unit_price' => 'Unit Price',
			'purchase_header_id' => 'Purchase Header',
			'unit_id' => 'Unit',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.product_name', $this->product_name, true);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.purchase_header_id', $this->purchase_header_id);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
