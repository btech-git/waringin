<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $company
 * @property string $address
 * @property string $city
 * @property string $province
 * @property string $phone
 * @property string $fax
 * @property string $email
 * @property string $bank_name
 * @property string $branch
 * @property string $note
 * @property integer $invoice_due_days
 * @property string $available_credit
 * @property string $credit_limit
 * @property string $discount_default
 * @property integer $is_inactive
 *
 * @property SaleHeader[] $saleHeaders
 * @property SaleReceiptHeader[] $saleReceiptHeaders
 */
class CustomerBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_customer';
	}

	public function rules()
	{
		return array(
			array('code, name, company', 'required'),
			array('email', 'email'),
			array('invoice_due_days, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, phone, fax, email', 'length', 'max'=>20),
			array('name, company, city, province, bank_name, branch', 'length', 'max'=>60),
			array('available_credit, credit_limit', 'length', 'max'=>18),
			array('discount_default', 'length', 'max'=>10),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, code, name, company, address, city, province, phone, fax, email, bank_name, branch, note, invoice_due_days, available_credit, credit_limit, discount_default, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleHeaders' => array(self::HAS_MANY, 'SaleHeader', 'customer_id'),
			'saleReceiptHeaders' => array(self::HAS_MANY, 'SaleReceiptHeader', 'customer_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'company' => 'Company',
			'address' => 'Address',
			'city' => 'City',
			'province' => 'Province',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'email' => 'Email',
			'bank_name' => 'Bank Name',
			'branch' => 'Branch',
			'note' => 'Note',
			'invoice_due_days' => 'Invoice Due Days',
			'available_credit' => 'Available Credit',
			'credit_limit' => 'Credit Limit',
			'discount_default' => 'Discount Default',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.company', $this->company, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.city', $this->city, true);
		$criteria->compare('t.province', $this->province, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.fax', $this->fax, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.bank_name', $this->bank_name, true);
		$criteria->compare('t.branch', $this->branch, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.invoice_due_days', $this->invoice_due_days);
		$criteria->compare('t.available_credit', $this->available_credit, true);
		$criteria->compare('t.credit_limit', $this->credit_limit, true);
		$criteria->compare('t.discount_default', $this->discount_default, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
