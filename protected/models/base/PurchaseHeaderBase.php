<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $downpayment_1
 * @property string $delivery_cost
 * @property string $other_cost
 * @property string $note
 * @property integer $supplier_id
 * @property integer $admin_id
 * @property integer $is_material
 * @property integer $is_delivered
 * @property integer $is_inactive
 *
 * @property PurchaseDetail[] $purchaseDetails
 * @property PurchaseDetailItem[] $purchaseDetailItems
 * @property PurchaseDetailMaterial[] $purchaseDetailMaterials
 * @property Supplier $supplier
 * @property Admin $admin
 * @property ReceiveHeader[] $receiveHeaders
 */
class PurchaseHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblwp_purchase_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, supplier_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, supplier_id, admin_id, is_material, is_delivered, is_inactive', 'numerical', 'integerOnly'=>true),
			array('downpayment_1, delivery_cost, other_cost', 'length', 'max'=>18),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, downpayment_1, delivery_cost, other_cost, note, supplier_id, admin_id, is_material, is_delivered, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseDetails' => array(self::HAS_MANY, 'PurchaseDetail', 'purchase_header_id'),
			'purchaseDetailItems' => array(self::HAS_MANY, 'PurchaseDetailItem', 'purchase_header_id'),
			'purchaseDetailMaterials' => array(self::HAS_MANY, 'PurchaseDetailMaterial', 'purchase_header_id'),
			'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'receiveHeaders' => array(self::HAS_MANY, 'ReceiveHeader', 'purchase_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'downpayment_1' => 'Downpayment 1',
			'delivery_cost' => 'Delivery Cost',
			'other_cost' => 'Other Cost',
			'note' => 'Note',
			'supplier_id' => 'Supplier',
			'admin_id' => 'Admin',
			'is_material' => 'Is Material',
			'is_delivered' => 'Is Delivered',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.downpayment_1', $this->downpayment_1, true);
		$criteria->compare('t.delivery_cost', $this->delivery_cost, true);
		$criteria->compare('t.other_cost', $this->other_cost, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_material', $this->is_material);
		$criteria->compare('t.is_delivered', $this->is_delivered);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
