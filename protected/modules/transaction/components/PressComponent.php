<?php

class PressComponent extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $pressHeader = PressHeader::model()->find(array(
            'order' => 'id DESC',
                ));

        if ($pressHeader !== null)
            $this->header->setCodeNumber($pressHeader->cn_ordinal, $pressHeader->cn_month, $pressHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {

        $this->details = array();
        $classifyDetails = ClassifyDetail::model()->findAllByAttributes(array
            ('classify_header_id' => $id)
        );

        foreach ($classifyDetails as $classifyDetail) {
            $detail = new PressDetailProduct();
            $detail->classify_detail_id = $classifyDetail->id;
            $this->details[] = $detail;
        }
    }

    public function removeDetailProductAt($index) {
        array_splice($this->detailProducts, $index, 1);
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
            $this->header->addError('error', $e->getMessage());
        }

        return $valid;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;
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
                $this->header->addError('error', 'Validate Details Error');
            else {
                $valid = $valid && $this->validateDetailsUnique();
                if (!$valid)
                    $this->header->addError('error', 'Validate Unique Error');
            }
        }

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('classify_detail_id');
                $valid = $valid && $detail->validate($fields);
                if (!$valid)
                    $this->header->addError('error', 'Validate Details Error');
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

                if ($this->details[$i]->classify_detail_id === $this->details[$j]->classify_detail_id) {
                    $valid = false;
                    $this->header->addError('error', 'Produk tidak boleh sama.');
                    break;
                }
            }
        }

        return $valid;
    }

    public function flush() {
        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            if ($detail->weight <= 0 || $detail->quantity <= 0)
                continue;
            if ($detail->isNewRecord)
                $detail->press_header_id = $this->header->id;

            $valid = $valid && $detail->save(false);
        }

        return $valid;
    }

    public function getTotalWeightClassify() {
        $total = 0.00;

        foreach ($this->detailClassifies as $detail)
            $total += $detail->weight;

        return $total;
    }

    public function getTotalWeight() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->weight;

        return $total;
    }

    public function getTotalQuantity() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->quantity;

        return $total;
    }

}
