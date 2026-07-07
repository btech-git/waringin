<?php

/**
 * @property integer $id
 * @property string $weight
 * @property integer $classify_header_id
 * @property integer $product_waste_id
 * @property integer $is_inactive
 *
 * @property ProductWaste $productWaste
 * @property ClassifyHeader $classifyHeader
 */
class ClassifyWasteBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_classify_waste';
	}

	public function rules()
	{
		return array(
			array('classify_header_id, product_waste_id', 'required'),
			array('classify_header_id, product_waste_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, weight, classify_header_id, product_waste_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productWaste' => array(self::BELONGS_TO, 'ProductWaste', 'product_waste_id'),
			'classifyHeader' => array(self::BELONGS_TO, 'ClassifyHeader', 'classify_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'weight' => 'Weight',
			'classify_header_id' => 'Classify Header',
			'product_waste_id' => 'Product Waste',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.classify_header_id', $this->classify_header_id);
		$criteria->compare('t.product_waste_id', $this->product_waste_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
