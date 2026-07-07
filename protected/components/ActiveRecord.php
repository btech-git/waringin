<?php

class ActiveRecord extends CActiveRecord
{
	const ACTIVE = 0;
	const INACTIVE = 1;
	const ACTIVE_LITERAL = 'Active';
	const INACTIVE_LITERAL = 'Inactive';
	const YES_LITERAL = 'Yes';
	const NO_LITERAL = 'No';
	
	const DELIVERY_1 = 0;
	const DELIVERY_2 = 1;
	const DELIVERY_LITERAL_1 = 'Ambil Sendiri';
	const DELIVERY_LITERAL_2 = 'Diantar';
	
	public function getStatusDelivery()
	{
		if($this->is_delivered == 0)
			return self::DELIVERY_LITERAL_1;
		else
			return self::DELIVERY_LITERAL_2;
	}
	
	public function getIsExtraPaid()
	{
		return ($this->is_extra_paid) ? 'Yes' : 'No';
	}

	public function getStatus()
	{
		return ($this->is_inactive) ? self::INACTIVE_LITERAL : self::ACTIVE_LITERAL;
	}
	
	public function getFlagLiteral($flag) {
		
		if($flag == 0)
			return self::DELIVERY_LITERAL_1;
		else
			return self::DELIVERY_LITERAL_2;
		
	}

	public function scopes()
	{
		$alias = $this->getTableAlias();
		
		return array(
			'active'=>array(
				'condition'=>"{$alias}.is_inactive = :is_inactive",
				'params'=>array(':is_inactive'=>self::ACTIVE),
			),
			'inactive'=>array(
				'condition'=>"{$alias}.is_inactive = :is_inactive",
				'params'=>array(':is_inactive'=>self::INACTIVE),
			),
			'latest'=>array(
				'order'=>"{$alias}.id DESC",
			),
			'oldest'=>array(
				'order'=>"{$alias}.id ASC",
			),
		);
	}

	public function limit($num = 10)
	{
		$this->getDbCriteria()->mergeWith(array('limit'=>$num));

		return $this;
	}
        
//        protected function afterSave()
//	{
//		parent::afterSave();
//
//		$history = new History();
//		$history->table_name = $this->tableName();
//		$history->record_id = $this->id;
//		
//		$history->new_data = serialize($this->attributes);
//		if (!$this->isNewRecord)
//			$history->old_data = serialize($this->oldAttributes);
//		
//		if (!Yii::app()->user->isGuest)
//		{
//			$user = Admin::model()->active()->findByPk(1);
//			$history->user_data = serialize($user->attributes);
//			$history->user_table = $user->tableName();
//		}
//		
//		$history->time = date(DATE_ATOM);
//
//		$history->save();
//	}
}