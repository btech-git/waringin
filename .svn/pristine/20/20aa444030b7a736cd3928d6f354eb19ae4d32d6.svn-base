<?php

class SaleReceiptHeader extends SaleReceiptHeaderBase {
    const CN_CONSTANT = 'SRCP';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getTotalDetail() {
        $total = 0.00;

        foreach ($this->saleReceiptDetails(array(
            'condition' => 'saleReceiptDetails.is_inactive = 0'
        )) as $detail)
            $total += $detail->saleInvoice->totalSale;

        return $total;
    }

    public function inactiveHeaderAndDetails() {
        //use transaction because updating many detail rows
        $transaction = $this->dbConnection->beginTransaction();
        try {
            //inactive header
            $this->is_inactive = ActiveRecord::INACTIVE;
            $valid = $this->update(array('is_inactive'));

            //if header is not valid, rollback
            if ($valid) {
                //edit model's detail, $this->(edit_this)Details
                foreach ($this->saleReceiptDetails as $detail) {
                    //set detail to inactive
                    $detail->is_inactive = ActiveRecord::INACTIVE;
                    $valid = $detail->update(array('is_inactive'));

                    if (!$valid)
                        break;
                }
                if ($valid)
                    $transaction->commit();
                else
                    $transaction->rollback();
            }
            else
                $transaction->rollback();
        } catch (Exception $e) {
            $transaction->rollback();
            throw $e;
        }
    }

}