<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $unit_id
 * @property integer $is_inactive
 *
 * @property ClassifyWaste[] $classifyWastes
 * @property Unit $unit
 */
class ProductWasteBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_product_waste';
	}

	public function rules()
	{
		return array(
			array('name, unit_id', 'required'),
			array('unit_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>100),
			// The following rule is used by search().
			array('id, name, unit_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'classifyWastes' => array(self::HAS_MANY, 'ClassifyWaste', 'product_waste_id'),
			'unit' => array(self::BELONGS_TO, 'Unit', 'unit_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'unit_id' => 'Unit',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
