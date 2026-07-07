<?php

/**
 * @property integer $id
 * @property string $unit_price
 * @property integer $product_category_id
 * @property integer $supplier_id
 * @property integer $is_inactive
 *
 * @property Supplier $supplier
 * @property ProductCategory $productCategory
 */
class ProductSupplierBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_product_supplier';
	}

	public function rules()
	{
		return array(
			array('product_category_id, supplier_id', 'required'),
			array('product_category_id, supplier_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, unit_price, product_category_id, supplier_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
			'productCategory' => array(self::BELONGS_TO, 'ProductCategory', 'product_category_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'unit_price' => 'Unit Price',
			'product_category_id' => 'Product Category',
			'supplier_id' => 'Supplier',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.product_category_id', $this->product_category_id);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
