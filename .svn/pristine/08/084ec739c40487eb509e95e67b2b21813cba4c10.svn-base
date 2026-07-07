<?php

/**
 * @property integer $id
 * @property string $unit_price
 * @property integer $classify_detail_id
 * @property integer $purchase_invoice_header_id
 * @property integer $is_inactive
 *
 * @property PurchaseInvoiceHeader $purchaseInvoiceHeader
 * @property ClassifyDetail $classifyDetail
 */
class PurchaseInvoiceDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_purchase_invoice_detail';
	}

	public function rules()
	{
		return array(
			array('classify_detail_id, purchase_invoice_header_id', 'required'),
			array('classify_detail_id, purchase_invoice_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, unit_price, classify_detail_id, purchase_invoice_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseInvoiceHeader' => array(self::BELONGS_TO, 'PurchaseInvoiceHeader', 'purchase_invoice_header_id'),
			'classifyDetail' => array(self::BELONGS_TO, 'ClassifyDetail', 'classify_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'unit_price' => 'Unit Price',
			'classify_detail_id' => 'Classify Detail',
			'purchase_invoice_header_id' => 'Purchase Invoice Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.unit_price', $this->unit_price, true);
		$criteria->compare('t.classify_detail_id', $this->classify_detail_id);
		$criteria->compare('t.purchase_invoice_header_id', $this->purchase_invoice_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
