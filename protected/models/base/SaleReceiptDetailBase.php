<?php

/**
 * @property integer $id
 * @property string $memo
 * @property integer $sale_receipt_header_id
 * @property integer $sale_invoice_id
 * @property integer $is_inactive
 *
 * @property SaleReceiptHeader $saleReceiptHeader
 * @property SaleInvoice $saleInvoice
 */
class SaleReceiptDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_sale_receipt_detail';
	}

	public function rules()
	{
		return array(
			array('sale_receipt_header_id, sale_invoice_id', 'required'),
			array('sale_receipt_header_id, sale_invoice_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('memo', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, memo, sale_receipt_header_id, sale_invoice_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleReceiptHeader' => array(self::BELONGS_TO, 'SaleReceiptHeader', 'sale_receipt_header_id'),
			'saleInvoice' => array(self::BELONGS_TO, 'SaleInvoice', 'sale_invoice_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'memo' => 'Memo',
			'sale_receipt_header_id' => 'Sale Receipt Header',
			'sale_invoice_id' => 'Sale Invoice',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.memo', $this->memo, true);
		$criteria->compare('t.sale_receipt_header_id', $this->sale_receipt_header_id);
		$criteria->compare('t.sale_invoice_id', $this->sale_invoice_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
