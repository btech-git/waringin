<?php

/**
 * @property integer $id
 * @property string $weight
 * @property integer $product_category_id
 * @property integer $receive_header_id
 * @property integer $is_inactive
 *
 * @property ReceiveHeader $receiveHeader
 * @property ProductCategory $productCategory
 */
class ReceiveDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_receive_detail';
	}

	public function rules()
	{
		return array(
			array('product_category_id, receive_header_id', 'required'),
			array('product_category_id, receive_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, weight, product_category_id, receive_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'receiveHeader' => array(self::BELONGS_TO, 'ReceiveHeader', 'receive_header_id'),
			'productCategory' => array(self::BELONGS_TO, 'ProductCategory', 'product_category_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'weight' => 'Weight',
			'product_category_id' => 'Product Category',
			'receive_header_id' => 'Receive Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.product_category_id', $this->product_category_id);
		$criteria->compare('t.receive_header_id', $this->receive_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
