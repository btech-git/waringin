<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $weight
 * @property string $memo
 * @property integer $classify_detail_id
 * @property integer $press_header_id
 * @property integer $is_inactive
 *
 * @property PressHeader $pressHeader
 * @property ClassifyDetail $classifyDetail
 */
class PressDetailProductBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_press_detail_product';
	}

	public function rules()
	{
		return array(
			array('quantity, weight, memo, classify_detail_id, press_header_id', 'required'),
			array('quantity, classify_detail_id, press_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, quantity, weight, memo, classify_detail_id, press_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'pressHeader' => array(self::BELONGS_TO, 'PressHeader', 'press_header_id'),
			'classifyDetail' => array(self::BELONGS_TO, 'ClassifyDetail', 'classify_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'weight' => 'Weight',
			'memo' => 'Memo',
			'classify_detail_id' => 'Classify Detail',
			'press_header_id' => 'Press Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.classify_detail_id', $this->classify_detail_id);
		$criteria->compare('t.press_header_id', $this->press_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
