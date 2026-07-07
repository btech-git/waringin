<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property integer $product_category_id
 * @property integer $unit_id
 * @property integer $is_shipping_fee
 * @property integer $is_inactive
 *
 * @property AdjustmentMaterialDetail[] $adjustmentMaterialDetails
 * @property BillOfMaterial[] $billOfMaterials
 * @property ClassifyDetail[] $classifyDetails
 * @property InventoryMaterial[] $inventoryMaterials
 * @property ProductCategory $productCategory
 * @property Unit $unit
 * @property ProductionRequestDetail[] $productionRequestDetails
 */
class ProductBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_product';
	}

	public function rules()
	{
		return array(
			array('name, product_category_id, unit_id', 'required'),
			array('product_category_id, unit_id, is_shipping_fee, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			array('description', 'safe'),
			// The following rule is used by search().
			array('id, name, description, product_category_id, unit_id, is_shipping_fee, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'adjustmentMaterialDetails' => array(self::HAS_MANY, 'AdjustmentMaterialDetail', 'product_id'),
			'billOfMaterials' => array(self::HAS_MANY, 'BillOfMaterial', 'product_id'),
			'classifyDetails' => array(self::HAS_MANY, 'ClassifyDetail', 'product_id'),
			'inventoryMaterials' => array(self::HAS_MANY, 'InventoryMaterial', 'product_id'),
			'productCategory' => array(self::BELONGS_TO, 'ProductCategory', 'product_category_id'),
			'unit' => array(self::BELONGS_TO, 'Unit', 'unit_id'),
			'productionRequestDetails' => array(self::HAS_MANY, 'ProductionRequestDetail', 'product_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'description' => 'Description',
			'product_category_id' => 'Product Category',
			'unit_id' => 'Unit',
			'is_shipping_fee' => 'Is Shipping Fee',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.product_category_id', $this->product_category_id);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.is_shipping_fee', $this->is_shipping_fee);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
