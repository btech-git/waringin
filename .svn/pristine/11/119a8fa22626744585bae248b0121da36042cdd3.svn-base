<?php

class JournalVoucherHeader extends JournalVoucherHeaderBase
{
	
        const CN_CONSTANT = 'AJP';
    
        public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}

	public function getTotalDebit()
	{
		$totalDebit = 0.00;

		foreach ($this->journalVoucherDetails as $detail)
			$totalDebit += $detail->debit;

		return $totalDebit;
	}

	public function getTotalKredit()
	{
		$totalKredit = 0.00;

		foreach ($this->journalVoucherDetails as $detail)
			$totalKredit += $detail->credit;

		return $totalKredit;
	}
}