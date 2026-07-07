<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $due_date
 * @property string $amount
 * @property string $note
 * @property string $downpayment_1
 * @property string $grand_total
 * @property integer $receive_header_id
 * @property integer $admin_id
 * @property integer $is_paid
 * @property integer $is_inactive
 *
 * @property ReceiveHeader $receiveHeader
 */
class PurchaseInvoiceItemBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblwp_purchase_invoice_item';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, due_date, receive_header_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, receive_header_id, admin_id, is_paid, is_inactive', 'numerical', 'integerOnly'=>true),
			array('amount, downpayment_1, grand_total', 'length', 'max'=>18),
			array('note', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, due_date, amount, note, downpayment_1, grand_total, receive_header_id, admin_id, is_paid, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'receiveHeader' => array(self::BELONGS_TO, 'ReceiveHeader', 'receive_header_id'),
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
			'amount' => 'Amount',
			'note' => 'Note',
			'downpayment_1' => 'Downpayment 1',
			'grand_total' => 'Grand Total',
			'receive_header_id' => 'Receive Header',
			'admin_id' => 'Admin',
			'is_paid' => 'Is Paid',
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
		$criteria->compare('t.amount', $this->amount, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.downpayment_1', $this->downpayment_1, true);
		$criteria->compare('t.grand_total', $this->grand_total, true);
		$criteria->compare('t.receive_header_id', $this->receive_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_paid', $this->is_paid);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
