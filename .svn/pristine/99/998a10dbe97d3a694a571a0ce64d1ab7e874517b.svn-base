<?php

/**
 * @property integer $id
 * @property string $quantity
 * @property string $weight
 * @property integer $production_request_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property ProductionMaterialDetail[] $productionMaterialDetails
 * @property ProductionRequestHeader $productionRequestHeader
 * @property Product $product
 */
class ProductionRequestDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_production_request_detail';
	}

	public function rules()
	{
		return array(
			array('production_request_header_id, product_id', 'required'),
			array('production_request_header_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('quantity, weight', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, quantity, weight, production_request_header_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productionMaterialDetails' => array(self::HAS_MANY, 'ProductionMaterialDetail', 'production_request_detail_id'),
			'productionRequestHeader' => array(self::BELONGS_TO, 'ProductionRequestHeader', 'production_request_header_id'),
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'weight' => 'Weight',
			'production_request_header_id' => 'Production Request Header',
			'product_id' => 'Product',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity, true);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.production_request_header_id', $this->production_request_header_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
