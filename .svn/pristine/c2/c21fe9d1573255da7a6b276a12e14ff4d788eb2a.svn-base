<?php

/**
 * @property integer $id
 * @property integer $item_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property Product $product
 * @property Item $item
 */
class BillOfMaterialBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_bill_of_material';
	}

	public function rules()
	{
		return array(
			array('item_id, product_id', 'required'),
			array('item_id, product_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, item_id, product_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
			'item' => array(self::BELONGS_TO, 'Item', 'item_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'item_id' => 'Item',
			'product_id' => 'Product',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.item_id', $this->item_id);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
