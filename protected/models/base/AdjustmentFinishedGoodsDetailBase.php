<?php

/**
 * @property integer $id
 * @property integer $quantity_current
 * @property integer $quantity_adjustment
 * @property integer $adjustment_finished_goods_header_id
 * @property integer $item_id
 * @property integer $is_inactive
 *
 * @property AdjustmentFinishedGoodsHeader $adjustmentFinishedGoodsHeader
 * @property Item $item
 */
class AdjustmentFinishedGoodsDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_adjustment_finished_goods_detail';
	}

	public function rules()
	{
		return array(
			array('adjustment_finished_goods_header_id, item_id', 'required'),
			array('quantity_current, quantity_adjustment, adjustment_finished_goods_header_id, item_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, quantity_current, quantity_adjustment, adjustment_finished_goods_header_id, item_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'adjustmentFinishedGoodsHeader' => array(self::BELONGS_TO, 'AdjustmentFinishedGoodsHeader', 'adjustment_finished_goods_header_id'),
			'item' => array(self::BELONGS_TO, 'Item', 'item_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity_current' => 'Quantity Current',
			'quantity_adjustment' => 'Quantity Adjustment',
			'adjustment_finished_goods_header_id' => 'Adjustment Finished Goods Header',
			'item_id' => 'Item',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity_current', $this->quantity_current);
		$criteria->compare('t.quantity_adjustment', $this->quantity_adjustment);
		$criteria->compare('t.adjustment_finished_goods_header_id', $this->adjustment_finished_goods_header_id);
		$criteria->compare('t.item_id', $this->item_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
