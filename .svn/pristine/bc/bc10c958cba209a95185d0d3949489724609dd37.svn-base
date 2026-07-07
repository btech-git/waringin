<?php

/**
 * @property integer $id
 * @property string $quantity
 * @property string $weight
 * @property integer $production_request_detail_id
 * @property integer $production_material_header_id
 * @property integer $is_inactive
 *
 * @property ProductionMaterialHeader $productionMaterialHeader
 * @property ProductionRequestDetail $productionRequestDetail
 */
class ProductionMaterialDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_production_material_detail';
	}

	public function rules()
	{
		return array(
			array('production_request_detail_id, production_material_header_id', 'required'),
			array('production_request_detail_id, production_material_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('quantity, weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, quantity, weight, production_request_detail_id, production_material_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productionMaterialHeader' => array(self::BELONGS_TO, 'ProductionMaterialHeader', 'production_material_header_id'),
			'productionRequestDetail' => array(self::BELONGS_TO, 'ProductionRequestDetail', 'production_request_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'weight' => 'Weight',
			'production_request_detail_id' => 'Production Request Detail',
			'production_material_header_id' => 'Production Material Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity, true);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.production_request_detail_id', $this->production_request_detail_id);
		$criteria->compare('t.production_material_header_id', $this->production_material_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
