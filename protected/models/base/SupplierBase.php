<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $company
 * @property string $address
 * @property string $city
 * @property string $province
 * @property string $phone
 * @property string $fax
 * @property string $email
 * @property string $bank_account
 * @property string $bank_name
 * @property string $branch
 * @property integer $invoice_due_days
 * @property string $note
 * @property string $available_credit
 * @property string $credit_limit
 * @property string $discount_default
 * @property string $fee_delivery
 * @property string $date_created
 * @property string $date_updated
 * @property integer $supplier_type
 * @property integer $is_inactive
 *
 * @property ProductSupplier[] $productSuppliers
 * @property PurchaseHeader[] $purchaseHeaders
 */
class SupplierBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_supplier';
	}

	public function rules()
	{
		return array(
			array('name, company, date_created', 'required'),
			array('email', 'email'),
			array('invoice_due_days, supplier_type, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, company, city, province, phone, fax, email, bank_account, bank_name, branch', 'length', 'max'=>60),
			array('available_credit, credit_limit, fee_delivery', 'length', 'max'=>18),
			array('discount_default', 'length', 'max'=>10),
			array('address, note, date_updated', 'safe'),
			// The following rule is used by search().
			array('id, name, company, address, city, province, phone, fax, email, bank_account, bank_name, branch, invoice_due_days, note, available_credit, credit_limit, discount_default, fee_delivery, date_created, date_updated, supplier_type, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productSuppliers' => array(self::HAS_MANY, 'ProductSupplier', 'supplier_id'),
			'purchaseHeaders' => array(self::HAS_MANY, 'PurchaseHeader', 'supplier_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'company' => 'Company',
			'address' => 'Address',
			'city' => 'City',
			'province' => 'Province',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'email' => 'Email',
			'bank_account' => 'Bank Account',
			'bank_name' => 'Bank Name',
			'branch' => 'Branch',
			'invoice_due_days' => 'Invoice Due Days',
			'note' => 'Note',
			'available_credit' => 'Available Credit',
			'credit_limit' => 'Credit Limit',
			'discount_default' => 'Discount Default',
			'fee_delivery' => 'Fee Delivery',
			'date_created' => 'Date Created',
			'date_updated' => 'Date Updated',
			'supplier_type' => 'Supplier Type',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.company', $this->company, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.city', $this->city, true);
		$criteria->compare('t.province', $this->province, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.fax', $this->fax, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.bank_account', $this->bank_account, true);
		$criteria->compare('t.bank_name', $this->bank_name, true);
		$criteria->compare('t.branch', $this->branch, true);
		$criteria->compare('t.invoice_due_days', $this->invoice_due_days);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.available_credit', $this->available_credit, true);
		$criteria->compare('t.credit_limit', $this->credit_limit, true);
		$criteria->compare('t.discount_default', $this->discount_default, true);
		$criteria->compare('t.fee_delivery', $this->fee_delivery, true);
		$criteria->compare('t.date_created', $this->date_created, true);
		$criteria->compare('t.date_updated', $this->date_updated, true);
		$criteria->compare('t.supplier_type', $this->supplier_type);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
