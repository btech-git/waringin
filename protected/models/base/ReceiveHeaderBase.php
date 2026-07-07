<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $note
 * @property string $manual_number
 * @property integer $purchase_header_id
 * @property integer $admin_id
 * @property integer $is_material
 * @property integer $is_inactive
 *
 * @property ClassifyHeader[] $classifyHeaders
 * @property PurchaseInvoiceItem[] $purchaseInvoiceItems
 * @property ReceiveDetail[] $receiveDetails
 * @property ReceiveDetailItem[] $receiveDetailItems
 * @property PurchaseHeader $purchaseHeader
 * @property Admin $admin
 */
class ReceiveHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblwp_receive_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, purchase_header_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, purchase_header_id, admin_id, is_material, is_inactive', 'numerical', 'integerOnly'=>true),
			array('manual_number', 'length', 'max'=>60),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, note, manual_number, purchase_header_id, admin_id, is_material, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'classifyHeaders' => array(self::HAS_MANY, 'ClassifyHeader', 'receive_header_id'),
			'purchaseInvoiceItems' => array(self::HAS_MANY, 'PurchaseInvoiceItem', 'receive_header_id'),
			'receiveDetails' => array(self::HAS_MANY, 'ReceiveDetail', 'receive_header_id'),
			'receiveDetailItems' => array(self::HAS_MANY, 'ReceiveDetailItem', 'receive_header_id'),
			'purchaseHeader' => array(self::BELONGS_TO, 'PurchaseHeader', 'purchase_header_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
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
			'note' => 'Note',
			'manual_number' => 'Manual Number',
			'purchase_header_id' => 'Purchase Header',
			'admin_id' => 'Admin',
			'is_material' => 'Is Material',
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
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.manual_number', $this->manual_number, true);
		$criteria->compare('t.purchase_header_id', $this->purchase_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_material', $this->is_material);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
