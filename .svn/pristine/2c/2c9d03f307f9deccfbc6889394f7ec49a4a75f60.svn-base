<?php

/**
 * @property integer $id
 * @property string $weight_current
 * @property string $weight_adjustment
 * @property integer $adjustment_material_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property Product $product
 * @property AdjustmentMaterialHeader $adjustmentMaterialHeader
 */
class AdjustmentMaterialDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_adjustment_material_detail';
	}

	public function rules()
	{
		return array(
			array('adjustment_material_header_id, product_id', 'required'),
			array('adjustment_material_header_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight_current, weight_adjustment', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, weight_current, weight_adjustment, adjustment_material_header_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
			'adjustmentMaterialHeader' => array(self::BELONGS_TO, 'AdjustmentMaterialHeader', 'adjustment_material_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'weight_current' => 'Weight Current',
			'weight_adjustment' => 'Weight Adjustment',
			'adjustment_material_header_id' => 'Adjustment Material Header',
			'product_id' => 'Product',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.weight_current', $this->weight_current, true);
		$criteria->compare('t.weight_adjustment', $this->weight_adjustment, true);
		$criteria->compare('t.adjustment_material_header_id', $this->adjustment_material_header_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
