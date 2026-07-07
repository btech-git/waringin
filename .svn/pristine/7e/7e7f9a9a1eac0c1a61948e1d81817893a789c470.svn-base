<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $is_inactive
 *
 * @property AdjustmentFinishedGoodsHeader[] $adjustmentFinishedGoodsHeaders
 * @property AdjustmentMaterialHeader[] $adjustmentMaterialHeaders
 * @property InventoryFinishedGoods[] $inventoryFinishedGoods
 * @property InventoryMaterial[] $inventoryMaterials
 */
class WarehouseBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_warehouse';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'adjustmentFinishedGoodsHeaders' => array(self::HAS_MANY, 'AdjustmentFinishedGoodsHeader', 'warehouse_id'),
			'adjustmentMaterialHeaders' => array(self::HAS_MANY, 'AdjustmentMaterialHeader', 'warehouse_id'),
			'inventoryFinishedGoods' => array(self::HAS_MANY, 'InventoryFinishedGoods', 'warehouse_id'),
			'inventoryMaterials' => array(self::HAS_MANY, 'InventoryMaterial', 'warehouse_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
