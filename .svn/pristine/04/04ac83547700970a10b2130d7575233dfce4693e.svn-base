<?php

class Supplier extends SupplierBase {

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function searchSortedByCompany() {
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
        $criteria->compare('t.invoice_due_days', $this->invoice_due_days);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.available_credit', $this->available_credit, true);
        $criteria->compare('t.credit_limit', $this->credit_limit, true);
        $criteria->compare('t.discount_default', $this->discount_default, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        $criteria->addCondition('t.supplier_type = 1');

        $sort = new CSort;
        $sort->defaultOrder = 't.company';

        return new CActiveDataProvider($this, array(
                    'criteria' => $criteria,
                    'sort' => $sort
                ));
    }

    public function searchSortedByCompanyItem() {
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
        $criteria->compare('t.invoice_due_days', $this->invoice_due_days);
        $criteria->compare('t.note', $this->note, true);
        $criteria->compare('t.available_credit', $this->available_credit, true);
        $criteria->compare('t.credit_limit', $this->credit_limit, true);
        $criteria->compare('t.discount_default', $this->discount_default, true);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        $criteria->addCondition('t.supplier_type = 2');

        $sort = new CSort;
        $sort->defaultOrder = 't.company';

        return new CActiveDataProvider($this, array(
                    'criteria' => $criteria,
                    'sort' => $sort
                ));
    }

    public function searchForAdminProduct() {
        $criteria = new CDbCriteria;

        $criteria->compare('t.is_inactive', $this->is_inactive);

        $criteria->addCondition('t.supplier_type = 2');

        return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => 50,
			),
		));
    }

    public function searchForAdminMaterial() {
        $criteria = new CDbCriteria;
        $criteria->compare('t.is_inactive', $this->is_inactive);

        $criteria->addCondition('t.supplier_type = 1');

        $sort = new CSort;
        $sort->defaultOrder = 't.company';

        return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
			'pagination' => array(
				'pageSize' => 50,
			),
            'sort' => $sort
        ));
    }

}