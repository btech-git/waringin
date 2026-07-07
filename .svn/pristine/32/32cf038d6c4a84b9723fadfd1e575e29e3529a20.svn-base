<?php

class Deposit extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $depositHeader = DepositHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($depositHeader !== null)
            $this->header->setCodeNumber($depositHeader->cn_ordinal, $depositHeader->cn_month, $depositHeader->cn_year);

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
                $detail = new DepositDetail();
                $detail->account_id = $accountId;
                $this->details[] = $detail;
            }
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate();
            if ($valid) {
                $valid = $valid && $this->flush();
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

    public function validate() {
        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        $valid = $valid && $this->validateDetailsCount();
        if (!$valid)
            $this->header->addError('error', 'Details Count Error');

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('amount', 'memo', 'description', 'account_id');
                $valid = $valid && $detail->validate($fields);
                if (!$valid)
                    $this->header->addError('error', 'Details Error');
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

    public function flush() {
        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            if ($detail->amount <= 0)
                continue;

            if ($detail->isNewRecord) {
                $detail->deposit_header_id = $this->header->id;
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
            $total += $detail->amount;

        return $total;
    }

}

