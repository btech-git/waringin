<?php

/**
 * @property integer $id
 * @property string $quantity
 * @property string $weight
 * @property string $memo
 * @property integer $production_receive_header_id
 * @property integer $item_id
 * @property integer $is_inactive
 *
 * @property Item $item
 * @property ProductionReceiveHeader $productionReceiveHeader
 */
class ProductionReceiveDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_production_receive_detail';
	}

	public function rules()
	{
		return array(
			array('production_receive_header_id, item_id', 'required'),
			array('production_receive_header_id, item_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('quantity, weight', 'length', 'max'=>18),
			array('memo', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, quantity, weight, memo, production_receive_header_id, item_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'item' => array(self::BELONGS_TO, 'Item', 'item_id'),
			'productionReceiveHeader' => array(self::BELONGS_TO, 'ProductionReceiveHeader', 'production_receive_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'weight' => 'Weight',
			'memo' => 'Memo',
			'production_receive_header_id' => 'Production Receive Header',
			'item_id' => 'Item',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity, true);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.production_receive_header_id', $this->production_receive_header_id);
		$criteria->compare('t.item_id', $this->item_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
