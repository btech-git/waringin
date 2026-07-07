<?php

/**
 * @property integer $id
 * @property string $weight
 * @property integer $product_id
 * @property integer $classify_header_id
 * @property integer $is_inactive
 *
 * @property Product $product
 * @property ClassifyHeader $classifyHeader
 * @property PressDetailProduct[] $pressDetailProducts
 * @property PurchaseInvoiceDetail[] $purchaseInvoiceDetails
 */
class ClassifyDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_classify_detail';
	}

	public function rules()
	{
		return array(
			array('product_id, classify_header_id', 'required'),
			array('product_id, classify_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, weight, product_id, classify_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
			'classifyHeader' => array(self::BELONGS_TO, 'ClassifyHeader', 'classify_header_id'),
			'pressDetailProducts' => array(self::HAS_MANY, 'PressDetailProduct', 'classify_detail_id'),
			'purchaseInvoiceDetails' => array(self::HAS_MANY, 'PurchaseInvoiceDetail', 'classify_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'weight' => 'Weight',
			'product_id' => 'Product',
			'classify_header_id' => 'Classify Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.product_id', $this->product_id);
		$criteria->compare('t.classify_header_id', $this->classify_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
