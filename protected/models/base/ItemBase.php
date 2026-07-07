<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $weight_standard
 * @property string $description
 * @property integer $item_category_id
 * @property integer $unit_id
 * @property integer $is_inactive
 *
 * @property AdjustmentFinishedGoodsDetail[] $adjustmentFinishedGoodsDetails
 * @property BillOfMaterial[] $billOfMaterials
 * @property InventoryFinishedGoods[] $inventoryFinishedGoods
 * @property ItemCategory $itemCategory
 * @property Unit $unit
 * @property ProductionReceiveDetail[] $productionReceiveDetails
 * @property SaleDetail[] $saleDetails
 */
class ItemBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_item';
	}

	public function rules()
	{
		return array(
			array('code, name, item_category_id, unit_id', 'required'),
			array('item_category_id, unit_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, name', 'length', 'max'=>60),
			array('weight_standard', 'length', 'max'=>10),
			array('description', 'safe'),
			// The following rule is used by search().
			array('id, code, name, weight_standard, description, item_category_id, unit_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'adjustmentFinishedGoodsDetails' => array(self::HAS_MANY, 'AdjustmentFinishedGoodsDetail', 'item_id'),
			'billOfMaterials' => array(self::HAS_MANY, 'BillOfMaterial', 'item_id'),
			'inventoryFinishedGoods' => array(self::HAS_MANY, 'InventoryFinishedGoods', 'item_id'),
			'itemCategory' => array(self::BELONGS_TO, 'ItemCategory', 'item_category_id'),
			'unit' => array(self::BELONGS_TO, 'Unit', 'unit_id'),
			'productionReceiveDetails' => array(self::HAS_MANY, 'ProductionReceiveDetail', 'item_id'),
			'saleDetails' => array(self::HAS_MANY, 'SaleDetail', 'item_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'weight_standard' => 'Weight Standard',
			'description' => 'Description',
			'item_category_id' => 'Item Category',
			'unit_id' => 'Unit',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.weight_standard', $this->weight_standard, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.item_category_id', $this->item_category_id);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
