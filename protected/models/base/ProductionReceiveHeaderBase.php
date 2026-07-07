<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $date_production
 * @property string $note
 * @property integer $employee_id
 * @property integer $production_request_header_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property ProductionReceiveDetail[] $productionReceiveDetails
 * @property ProductionRequestHeader $productionRequestHeader
 * @property Employee $employee
 * @property Admin $admin
 */
class ProductionReceiveHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblwp_production_receive_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, date_production, employee_id, production_request_header_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, employee_id, production_request_header_id, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('note', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, date_production, note, employee_id, production_request_header_id, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productionReceiveDetails' => array(self::HAS_MANY, 'ProductionReceiveDetail', 'production_receive_header_id'),
			'productionRequestHeader' => array(self::BELONGS_TO, 'ProductionRequestHeader', 'production_request_header_id'),
			'employee' => array(self::BELONGS_TO, 'Employee', 'employee_id'),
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
			'date_production' => 'Date Production',
			'note' => 'Note',
			'employee_id' => 'Employee',
			'production_request_header_id' => 'Production Request Header',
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
		$criteria->compare('t.date_production', $this->date_production, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.employee_id', $this->employee_id);
		$criteria->compare('t.production_request_header_id', $this->production_request_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
