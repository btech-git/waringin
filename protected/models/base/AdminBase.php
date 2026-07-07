<?php

/**
 * @property integer $id
 * @property string $updated_time
 * @property string $first_name
 * @property string $last_name
 * @property string $username
 * @property string $password
 * @property string $salt
 * @property string $address
 * @property string $phone
 * @property string $cell_phone
 * @property string $email
 * @property integer $is_inactive
 *
 * @property AdjustmentFinishedGoodsHeader[] $adjustmentFinishedGoodsHeaders
 * @property AdjustmentMaterialHeader[] $adjustmentMaterialHeaders
 * @property ClassifyHeader[] $classifyHeaders
 * @property DeliveryHeader[] $deliveryHeaders
 * @property DepositHeader[] $depositHeaders
 * @property ExpenseHeader[] $expenseHeaders
 * @property InventoryFinishedGoods[] $inventoryFinishedGoods
 * @property InventoryMaterial[] $inventoryMaterials
 * @property JournalAccounting[] $journalAccountings
 * @property JournalVoucherHeader[] $journalVoucherHeaders
 * @property PressHeader[] $pressHeaders
 * @property ProductionReceiveHeader[] $productionReceiveHeaders
 * @property ProductionRequestHeader[] $productionRequestHeaders
 * @property PurchaseHeader[] $purchaseHeaders
 * @property PurchaseInvoiceHeader[] $purchaseInvoiceHeaders
 * @property ReceiveHeader[] $receiveHeaders
 * @property SaleHeader[] $saleHeaders
 * @property SalePaymentHeader[] $salePaymentHeaders
 * @property SaleReceiptHeader[] $saleReceiptHeaders
 * @property SaleReturnHeader[] $saleReturnHeaders
 */
class AdminBase extends ActiveRecord
{
        public $current_password = '';
        public $new_password = '';
        public $confirm_password = '';
        public $roles = array();
        
	public function tableName()
	{
		return 'tblwp_admin';
	}

	public function rules()
	{
		return array(
			array('updated_time, first_name, username, password, salt', 'required'),
			array('email', 'email'),
			array('is_inactive', 'numerical', 'integerOnly'=>true),
			array('first_name, last_name, username, phone, cell_phone, email', 'length', 'max'=>60),
			array('password', 'length', 'max'=>40),
			array('salt', 'length', 'max'=>32),
			array('address, roles', 'safe'),

			//rules for password
			array('current_password, new_password, confirm_password', 'length', 'max' => 40),
			array('new_password, confirm_password', 'required', 'on' => 'insert, changePassword'),
			array('confirm_password', 'compare', 'compareAttribute' => 'new_password', 'on' => 'insert, changePassword'),
			array('current_password', 'required', 'on' => 'changePassword'),
			array('current_password', 'authenticatePassword', 'on' => 'changePassword'),
                    
			// The following rule is used by search().
			array('id, updated_time, first_name, last_name, username, password, salt, address, phone, cell_phone, email, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'adjustmentFinishedGoodsHeaders' => array(self::HAS_MANY, 'AdjustmentFinishedGoodsHeader', 'admin_id'),
			'adjustmentMaterialHeaders' => array(self::HAS_MANY, 'AdjustmentMaterialHeader', 'admin_id'),
			'classifyHeaders' => array(self::HAS_MANY, 'ClassifyHeader', 'admin_id'),
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'admin_id'),
			'depositHeaders' => array(self::HAS_MANY, 'DepositHeader', 'admin_id'),
			'expenseHeaders' => array(self::HAS_MANY, 'ExpenseHeader', 'admin_id'),
			'inventoryFinishedGoods' => array(self::HAS_MANY, 'InventoryFinishedGoods', 'admin_id'),
			'inventoryMaterials' => array(self::HAS_MANY, 'InventoryMaterial', 'admin_id'),
			'journalAccountings' => array(self::HAS_MANY, 'JournalAccounting', 'admin_id'),
			'journalVoucherHeaders' => array(self::HAS_MANY, 'JournalVoucherHeader', 'admin_id'),
			'pressHeaders' => array(self::HAS_MANY, 'PressHeader', 'admin_id'),
			'productionReceiveHeaders' => array(self::HAS_MANY, 'ProductionReceiveHeader', 'admin_id'),
			'productionRequestHeaders' => array(self::HAS_MANY, 'ProductionRequestHeader', 'admin_id'),
			'purchaseHeaders' => array(self::HAS_MANY, 'PurchaseHeader', 'admin_id'),
			'purchaseInvoiceHeaders' => array(self::HAS_MANY, 'PurchaseInvoiceHeader', 'admin_id'),
			'receiveHeaders' => array(self::HAS_MANY, 'ReceiveHeader', 'admin_id'),
			'saleHeaders' => array(self::HAS_MANY, 'SaleHeader', 'admin_id'),
			'salePaymentHeaders' => array(self::HAS_MANY, 'SalePaymentHeader', 'admin_id'),
			'saleReceiptHeaders' => array(self::HAS_MANY, 'SaleReceiptHeader', 'admin_id'),
			'saleReturnHeaders' => array(self::HAS_MANY, 'SaleReturnHeader', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'updated_time' => 'Updated Time',
			'first_name' => 'First Name',
			'last_name' => 'Last Name',
			'username' => 'Username',
			'password' => 'Password',
			'salt' => 'Salt',
			'address' => 'Address',
			'phone' => 'Phone',
			'cell_phone' => 'Cell Phone',
			'email' => 'Email',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.updated_time', $this->updated_time, true);
		$criteria->compare('t.first_name', $this->first_name, true);
		$criteria->compare('t.last_name', $this->last_name, true);
		$criteria->compare('t.username', $this->username, true);
		$criteria->compare('t.password', $this->password, true);
		$criteria->compare('t.salt', $this->salt, true);
		$criteria->compare('t.address', $this->address, true);
		$criteria->compare('t.phone', $this->phone, true);
		$criteria->compare('t.cell_phone', $this->cell_phone, true);
		$criteria->compare('t.email', $this->email, true);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
