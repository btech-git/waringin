<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property integer $purchase_detail_item_id
 * @property integer $receive_header_id
 * @property integer $is_inactive
 *
 * @property ReceiveHeader $receiveHeader
 * @property PurchaseDetailItem $purchaseDetailItem
 */
class ReceiveDetailItemBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_receive_detail_item';
	}

	public function rules()
	{
		return array(
			array('quantity, purchase_detail_item_id, receive_header_id', 'required'),
			array('quantity, purchase_detail_item_id, receive_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, quantity, purchase_detail_item_id, receive_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'receiveHeader' => array(self::BELONGS_TO, 'ReceiveHeader', 'receive_header_id'),
			'purchaseDetailItem' => array(self::BELONGS_TO, 'PurchaseDetailItem', 'purchase_detail_item_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity' => 'Quantity',
			'purchase_detail_item_id' => 'Purchase Detail Item',
			'receive_header_id' => 'Receive Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.purchase_detail_item_id', $this->purchase_detail_item_id);
		$criteria->compare('t.receive_header_id', $this->receive_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
