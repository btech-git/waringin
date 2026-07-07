<?php

/**
 * @property integer $id
 * @property string $quantity
 * @property string $weight
 * @property string $unit_price
 * @property integer $item_id
 * @property integer $sale_header_id
 * @property integer $is_inactive
 *
 * @property DeliveryDetail[] $deliveryDetails
 * @property Item $item
 * @property SaleHeader $saleHeader
 * @property SaleReturnDetail[] $saleReturnDetails
 */
class SaleDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_sale_detail';
	}

	public function rules()
	{
		return array(
			array('quantity, weight, unit_price, item_id, sale_header_id', 'required'),
			array('item_id, sale_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('quantity, weight', 'length', 'max'=>10),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, quantity, weight, unit_price, item_id, sale_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'deliveryDetails' => array(self::HAS_MANY, 'DeliveryDetail', 'sale_detail_id'),
			'item' => array(self::BELONGS_TO, 'Item', 'item_id'),
			'saleHeader' => array(self::BELONGS_TO, 'SaleHeader', 'sale_header_id'),
			'saleReturnDetails' => array(self::HAS_MANY, 'SaleReturnDetail', 'sale_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'weight' => 'Weight',
			'unit_price' => 'Unit Price',
			'item_id' => 'Item',
			'sale_header_id' => 'Sale Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity, true);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.item_id', $this->item_id);
		$criteria->compare('t.sale_header_id', $this->sale_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
