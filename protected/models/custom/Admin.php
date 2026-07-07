<?php

class Admin extends AdminBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getHash($word)
	{
		return sha1($word . $this->salt);
	}

	public function checkPassword($password)
	{
//            echo $this->getHash($password);
		return $this->password === $this->getHash($password);
	}
        
 	public function beforeValidate()
	{
		if (parent::beforeValidate())
		{
                    //MENAMBAHKAN UPDATE DATETIME
                    $this->updated_time = date(DATE_ATOM);
                        if ($this->scenario === 'insert')
                        {
                            $this->salt = md5(uniqid());
                            $this->password = $this->getHash($this->new_password);
                            
                        }
			
			
			return true;
		}
		else
			return false;
	}
        
	public function beforeSave()
	{
		if (parent::beforeSave())
		{
			
                        if ($this->scenario === 'changePassword')
                        {  
                            $this->salt = md5(uniqid());
                            $this->password = $this->getHash($this->new_password);
			}
			return true;
		}
		else
			return false;
	}
        
	public function authenticatePassword($attribute, $params)
	{
		if (!$this->checkPassword($this->$attribute))
			$this->addError($attribute, 'Password is incorrect');
	}        
        
	public function afterFind()
	{
		parent::afterFind();

		$auth = Yii::app()->authManager;

		$authItems = array_keys($auth->getAuthItems(null, $this->id));
		$this->roles = empty($authItems) ? array() : array_combine($authItems, $authItems);
	}
        

        
	public function afterSave()
	{
		parent::afterSave();

		$auth = Yii::app()->authManager;
		if ($this->scenario === 'insert')
		{
			foreach ($this->roles as $role)
			{
				$auth->assign($role, $this->id);
			}
		}
		else
		{
			$authItems = array_keys($auth->getAuthItems(null, $this->id));
			$assignedRoles = empty($authItems) ? array() : array_combine($authItems, $authItems);

			foreach ($this->roles as $role)
			{
				if (!$auth->isAssigned($role, $this->id))
					$auth->assign($role, $this->id);

				unset($assignedRoles[$role]);
			}

			foreach ($assignedRoles as $role)
			{
				$auth->revoke($role, $this->id);
			}
		}
	}
        
        public function searchWithPaging()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.username', $this->username, true);
		$criteria->compare('t.password', $this->password, true);
		$criteria->compare('t.salt', $this->salt, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
                    'criteria' => $criteria,
                    'pagination' => array(
                        'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
                    ),
                ));
	}           
}
