<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_manual
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $due_date
 * @property string $note
 * @property string $classify_total_amount
 * @property string $miscellaneous_fee
 * @property string $sub_total
 * @property string $downpayment_1
 * @property string $downpayment_2
 * @property string $grand_total
 * @property integer $classify_header_id
 * @property integer $admin_id
 * @property integer $is_paid
 * @property integer $is_extra_paid
 * @property integer $is_inactive
 *
 * @property PurchaseInvoiceCategory[] $purchaseInvoiceCategories
 * @property PurchaseInvoiceDetail[] $purchaseInvoiceDetails
 * @property ClassifyHeader $classifyHeader
 * @property Admin $admin
 * @property SupplierInvoice[] $supplierInvoices
 */
class PurchaseInvoiceHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblwp_purchase_invoice_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_manual, cn_month, cn_year, date, due_date, classify_header_id, admin_id', 'required'),
			array('cn_ordinal, cn_manual, cn_month, cn_year, classify_header_id, admin_id, is_paid, is_extra_paid, is_inactive', 'numerical', 'integerOnly'=>true),
			array('classify_total_amount, miscellaneous_fee, sub_total, downpayment_1, downpayment_2, grand_total', 'length', 'max'=>18),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_manual, cn_month, cn_year, date, due_date, note, classify_total_amount, miscellaneous_fee, sub_total, downpayment_1, downpayment_2, grand_total, classify_header_id, admin_id, is_paid, is_extra_paid, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseInvoiceCategories' => array(self::HAS_MANY, 'PurchaseInvoiceCategory', 'purchase_invoice_header'),
			'purchaseInvoiceDetails' => array(self::HAS_MANY, 'PurchaseInvoiceDetail', 'purchase_invoice_header_id'),
			'classifyHeader' => array(self::BELONGS_TO, 'ClassifyHeader', 'classify_header_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'supplierInvoices' => array(self::HAS_MANY, 'SupplierInvoice', 'purchase_invoice_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_manual' => 'Cn Manual',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'due_date' => 'Due Date',
			'note' => 'Note',
			'classify_total_amount' => 'Classify Total Amount',
			'miscellaneous_fee' => 'Miscellaneous Fee',
			'sub_total' => 'Sub Total',
			'downpayment_1' => 'Downpayment 1',
			'downpayment_2' => 'Downpayment 2',
			'grand_total' => 'Grand Total',
			'classify_header_id' => 'Classify Header',
			'admin_id' => 'Admin',
			'is_paid' => 'Is Paid',
			'is_extra_paid' => 'Is Extra Paid',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_manual', $this->cn_manual);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.due_date', $this->due_date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.classify_total_amount', $this->classify_total_amount, true);
		$criteria->compare('t.miscellaneous_fee', $this->miscellaneous_fee, true);
		$criteria->compare('t.sub_total', $this->sub_total, true);
		$criteria->compare('t.downpayment_1', $this->downpayment_1, true);
		$criteria->compare('t.downpayment_2', $this->downpayment_2, true);
		$criteria->compare('t.grand_total', $this->grand_total, true);
		$criteria->compare('t.classify_header_id', $this->classify_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_paid', $this->is_paid);
		$criteria->compare('t.is_extra_paid', $this->is_extra_paid);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
