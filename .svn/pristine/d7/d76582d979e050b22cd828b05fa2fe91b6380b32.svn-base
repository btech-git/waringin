<?php

class SaleReceipt extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $saleReceiptHeader = SaleReceiptHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($saleReceiptHeader !== null)
            $this->header->setCodeNumber($saleReceiptHeader->cn_ordinal, $saleReceiptHeader->cn_month, $saleReceiptHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {
        $saleInvoice = SaleInvoice::model()->findByPk($id);

        if ($saleInvoice !== null) {
            $exist = false;
            foreach ($this->details as $i => $detail) {
                if ($saleInvoice->id === $detail->sale_invoice_id) {
                    $exist = true;
                    break;
                }
            }
//            if ($saleInvoice->deliveryHeader->deliveryDetails[0]->saleDetail->saleHeader->customer->id !== $this->header->customer_id)
//                $exist = true;

            if (!$exist) {
                $detail = new SaleReceiptDetail();
                $detail->sale_invoice_id = $saleInvoice->id;
                $this->details[] = $detail;
            }
        }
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
            $valid = $this->validate();
            if ($valid) {
                $valid = $this->flush() && $valid;

                if ($valid)
                    $dbTransaction->commit();
                else {
                    $dbTransaction->rollback();
                    $this->header->addError('error', 'Flush Error');
                }
            } else {
                $dbTransaction->rollback();
                $this->header->addError('error', 'Validate Error');
            }
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
            $this->header->addError('error', 'Exception Error');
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
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        else {
            $valid = $valid && $this->validateDetailsCount();
            if (!$valid)
                $this->header->addError('error', 'Details Count Error');

            else {
                $valid = $valid && $this->validateDetailsUnique();
                if (!$valid)
                    $this->header->addError('error', 'Details Unique Error');
            }
        }

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('sale_invoice_id');
                $valid = $valid && $detail->validate($fields);
            }
        }
        else
            $valid = false;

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

                if ($this->details[$i]->sale_invoice_id === $this->details[$j]->sale_invoice_id) {
                    $valid = false;
                    $this->header->addError('error', 'Sale Invoice tidak boleh sama.');
                    break;
                }
            }
        }

        return $valid;
    }

    public function flush() {
        $this->header->grand_total = $this->total;

        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            if ($detail->isNewRecord) {
                $detail->sale_receipt_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            } else {
                if ($detail->is_inactive == 1) {
                    $detail->delete();
                    continue;
                }
                else
                    $valid = $valid && $detail->save(false);
            }
        }

        return $valid;
    }

    public function getTotal() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->saleInvoice->totalSale;

        return $total;
    }

}
