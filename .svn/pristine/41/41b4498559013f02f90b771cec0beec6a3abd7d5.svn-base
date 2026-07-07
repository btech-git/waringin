<?php

/**
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property integer $is_inactive
 *
 * @property ProductionReceiveHeader[] $productionReceiveHeaders
 * @property SalePaymentHeader[] $salePaymentHeaders
 */
class EmployeeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblwp_employee';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('name, description', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, description, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productionReceiveHeaders' => array(self::HAS_MANY, 'ProductionReceiveHeader', 'employee_id'),
			'salePaymentHeaders' => array(self::HAS_MANY, 'SalePaymentHeader', 'employee_id_authorized'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'description' => 'Description',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.description', $this->description, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
