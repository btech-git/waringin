<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $due_date
 * @property string $reference
 * @property string $note
 * @property integer $delivery_header_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property DeliveryHeader $deliveryHeader
 * @property SaleReceiptDetail[] $saleReceiptDetails
 */
class SaleInvoiceBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblwp_sale_invoice';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, due_date, delivery_header_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, delivery_header_id, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('reference', 'length', 'max'=>60),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, due_date, reference, note, delivery_header_id, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'deliveryHeader' => array(self::BELONGS_TO, 'DeliveryHeader', 'delivery_header_id'),
			'saleReceiptDetails' => array(self::HAS_MANY, 'SaleReceiptDetail', 'sale_invoice_id'),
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
			'due_date' => 'Due Date',
			'reference' => 'Reference',
			'note' => 'Note',
			'delivery_header_id' => 'Delivery Header',
			'admin_id' => 'Admin',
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
		$criteria->compare('t.due_date', $this->due_date, true);
		$criteria->compare('t.reference', $this->reference, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.delivery_header_id', $this->delivery_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
