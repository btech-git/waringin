<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $customer_order_date
 * @property string $note
 * @property string $shipping_fee
 * @property string $discount
 * @property string $exchange_rate
 * @property integer $customer_id
 * @property integer $currency_id
 * @property integer $admin_id
 * @property integer $is_tax
 * @property integer $is_inactive
 *
 * @property DeliveryHeader[] $deliveryHeaders
 * @property SaleDetail[] $saleDetails
 * @property Customer $customer
 * @property Admin $admin
 * @property Currency $currency
 * @property SaleReturnHeader[] $saleReturnHeaders
 */
class SaleHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblwp_sale_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, customer_order_date, customer_id, currency_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, customer_id, currency_id, admin_id, is_tax, is_inactive', 'numerical', 'integerOnly'=>true),
			array('shipping_fee, exchange_rate', 'length', 'max'=>18),
			array('discount', 'length', 'max'=>10),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, customer_order_date, note, shipping_fee, discount, exchange_rate, customer_id, currency_id, admin_id, is_tax, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'sale_header_id'),
			'saleDetails' => array(self::HAS_MANY, 'SaleDetail', 'sale_header_id'),
			'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'currency' => array(self::BELONGS_TO, 'Currency', 'currency_id'),
			'saleReturnHeaders' => array(self::HAS_MANY, 'SaleReturnHeader', 'sale_header_id'),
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
			'customer_order_date' => 'Customer Order Date',
			'note' => 'Note',
			'shipping_fee' => 'Shipping Fee',
			'discount' => 'Discount',
			'exchange_rate' => 'Exchange Rate',
			'customer_id' => 'Customer',
			'currency_id' => 'Currency',
			'admin_id' => 'Admin',
			'is_tax' => 'Is Tax',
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
		$criteria->compare('t.customer_order_date', $this->customer_order_date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.shipping_fee', $this->shipping_fee, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.exchange_rate', $this->exchange_rate, true);
		$criteria->compare('t.customer_id', $this->customer_id);
		$criteria->compare('t.currency_id', $this->currency_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
