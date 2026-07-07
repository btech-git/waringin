<?php

class SalePayment extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $salePaymentHeader = SalePaymentHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($salePaymentHeader !== null)
            $this->header->setCodeNumber($salePaymentHeader->cn_ordinal, $salePaymentHeader->cn_month, $salePaymentHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($accountId) {
        $account = Account::model()->findByPk($accountId);
        if ($account != NULL) {
            $exist = FALSE;
            foreach ($this->details as $detail) {
                if ($detail->account_id === $accountId) {
                    $exist = TRUE;
                    break;
                }
            }

            if (!$exist) {
                $detail = new SalePaymentDetail();
                $detail->account_id = $accountId;
                $this->details[] = $detail;
            }
        }


//		$saleInvoice = SaleInvoice::model()->findByPk($id);
//
//                if ($saleInvoice !== null)
//                {
//                    $exist = false;
//                    foreach ($this->details as $i => $detail)
//                    {
//                        if ($saleInvoice->id === $detail->sale_invoice_id)
//                        {
//                            $exist = true;
//                            break;
//                        }
//                    }
//
//                    if ($saleInvoice->deliveryHeader->saleHeader->customer->id !== $this->header->customer_id)	//users have to select customer first before selecting detail
//                                {
//                                        $this->header->addError('error', 'Please Select Customer First');
//                                        $exist = true;
//                                }
//
//                    if (!$exist)
//                    {
//                        $detail = new SalePaymentDetail();
//                        $detail->sale_invoice_id = $saleInvoice->id;
//                        $this->details[] = $detail;
//                    }
//                }
    }

    public function resetDetail() {
        $this->details = array();
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && $this->flush();
            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;

            foreach ($this->details as $detail)
                $valid = $valid && $detail->delete();

            $valid = $valid && $this->header->delete();

//			foreach ($this->details as $detail)
//			{
//				$saleInvoice = $detail->saleInvoice;
//
//				$saleInvoice->payment_total = $saleInvoice->totalPayment;
//				$saleInvoice->return_total = $saleInvoice->totalReturn;
//
//				$valid = $valid && $saleInvoice->update(array('return_total', 'payment_total'));
//			}

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function validate() {
        $valid = $this->header->validate();

        $valid = $valid && $this->validateDetailsCount();
        $valid = $valid && $this->validateDetailsUnique();

        if ($valid) {
            $returnCount = 0;
            foreach ($this->details as $detail) {


                $fields = array('account_id', 'amount', 'payment_type_id');
                $valid = $valid && $detail->validate($fields);
            }
        }

        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

    public function validateDetailsUnique() {
        $valid = true;

        $detailsCount = count($this->details);
        for ($i = 0; $i < $detailsCount; $i++) {
            for ($j = $i; $j < $detailsCount; $j++) {
                if ($i === $j)
                    continue;

                if ($this->details[$i]->account_id === $this->details[$j]->account_id &&
                        $this->details[$i]->payment_type_id === $this->details[$j]->payment_type_id) {
                    $valid = false;
                    $this->header->addError('error', 'Nama Akun dan Tipe Pembayaran tidak boleh sama.');
                    break;
                }
            }
        }

        return $valid;
    }

    public function flush() {
        $valid = $this->header->save(false);

        if (!empty($this->details)) {
            foreach ($this->details as $detail) {
                //			if ($detail->amount <= 0)
                //				continue;

                if ($detail->isNewRecord) {
                    $detail->sale_payment_header_id = $this->header->id;
                    $valid = $valid && $detail->save(false);
                } else {
                    if ((int) $detail->is_inactive === 1)
                        $valid = $valid && $detail->delete();
                    else
                        $valid = $valid && $detail->save(false);
                }
            }
        }

        if ($valid) {
//			foreach ($this->details as $detail)
//			{
//				$saleInvoice = $detail->saleInvoice;
//
//				$saleInvoice->payment_total = $saleInvoice->totalPayment;
//				$saleInvoice->return_total = $saleInvoice->totalReturn;
//
//				$valid = $valid && $saleInvoice->update(array('return_total', 'payment_total'));
//			}
        }

        return $valid;
    }

    public function getTotalDetailInvoice() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->totalInvoice;

        return $total;
    }

    public function getTotalSaleReturn() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->totalReturn;

        return $total;
    }

    public function getTotalPayment() {
        $payment = 0.00;

        foreach ($this->details as $detail)
            $payment += $detail->totalPayment;

        return $payment;
    }

    public function getTotalInvoicePaid() {
        return $this->getTotalDetailInvoice() - $this->getTotalSaleReturn() - $this->getTotalPayment();
    }

    public function getTotalAmount() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->amount;

        return $total;
    }

    public function getRemaining() { //remaining = total invoice - has paid - total return - current payment
//		if ($this->header->saleReturnHeader !== null)
//			return $this->totalInvoicePaid - $this->header->saleReturnHeader->grandTotal - $this->getTotalAmount();
//		else
//			return $this->totalInvoicePaid - $this->getTotalAmount();
//                

        $saleReceiptTotal = 0.00;
        if ($this->header->sale_receipt_header_id != null)
            $saleReceiptTotal = $this->header->saleReceiptHeader->grand_total;

        return $saleReceiptTotal - $this->getTotalAmount();
    }

}
