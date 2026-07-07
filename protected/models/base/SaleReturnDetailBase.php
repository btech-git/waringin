<?php

/**
 * @property integer $id
 * @property string $quantity
 * @property integer $sale_detail_id
 * @property integer $sale_return_header_id
 * @property integer $is_inactive
 *
 * @property SaleReturnHeader $saleReturnHeader
 * @property SaleDetail $saleDetail
 */
class SaleReturnDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_sale_return_detail';
	}

	public function rules()
	{
		return array(
			array('quantity, sale_detail_id, sale_return_header_id', 'required'),
			array('sale_detail_id, sale_return_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('quantity', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, quantity, sale_detail_id, sale_return_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleReturnHeader' => array(self::BELONGS_TO, 'SaleReturnHeader', 'sale_return_header_id'),
			'saleDetail' => array(self::BELONGS_TO, 'SaleDetail', 'sale_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'sale_detail_id' => 'Sale Detail',
			'sale_return_header_id' => 'Sale Return Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity, true);
		$criteria->compare('t.sale_detail_id', $this->sale_detail_id);
		$criteria->compare('t.sale_return_header_id', $this->sale_return_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
