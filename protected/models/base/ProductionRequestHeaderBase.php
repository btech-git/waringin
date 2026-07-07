<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date_production
 * @property string $date_request
 * @property string $note
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property ProductionMaterialHeader[] $productionMaterialHeaders
 * @property ProductionReceiveHeader[] $productionReceiveHeaders
 * @property ProductionRequestDetail[] $productionRequestDetails
 * @property Admin $admin
 */
class ProductionRequestHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblwp_production_request_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date_production, date_request, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('note', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date_production, date_request, note, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productionMaterialHeaders' => array(self::HAS_MANY, 'ProductionMaterialHeader', 'production_request_header_id'),
			'productionReceiveHeaders' => array(self::HAS_MANY, 'ProductionReceiveHeader', 'production_request_header_id'),
			'productionRequestDetails' => array(self::HAS_MANY, 'ProductionRequestDetail', 'production_request_header_id'),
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
			'date_production' => 'Date Production',
			'date_request' => 'Date Request',
			'note' => 'Note',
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
		$criteria->compare('t.date_production', $this->date_production, true);
		$criteria->compare('t.date_request', $this->date_request, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
