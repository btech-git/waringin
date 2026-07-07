<?php

/**
 * @property integer $id
 * @property string $quantity
 * @property string $weight
 * @property integer $sale_detail_id
 * @property integer $delivery_header_id
 * @property integer $is_inactive
 *
 * @property SaleDetail $saleDetail
 * @property DeliveryHeader $deliveryHeader
 */
class DeliveryDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_delivery_detail';
	}

	public function rules()
	{
		return array(
			array('quantity, sale_detail_id, delivery_header_id', 'required'),
			array('sale_detail_id, delivery_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('quantity, weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, quantity, weight, sale_detail_id, delivery_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleDetail' => array(self::BELONGS_TO, 'SaleDetail', 'sale_detail_id'),
			'deliveryHeader' => array(self::BELONGS_TO, 'DeliveryHeader', 'delivery_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'weight' => 'Weight',
			'sale_detail_id' => 'Sale Detail',
			'delivery_header_id' => 'Delivery Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity, true);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.sale_detail_id', $this->sale_detail_id);
		$criteria->compare('t.delivery_header_id', $this->delivery_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
