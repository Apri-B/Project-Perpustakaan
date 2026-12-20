<?php

use App\Libraries\LoanFine;
use PHPUnit\Framework\TestCase;

final class LoanFineTest extends TestCase
{
    public function testNoFineIsChargedBeforeOrOnTheDueDate(): void
    {
        $this->assertSame(0, LoanFine::amount('2026-12-10', '2026-12-09'));
        $this->assertSame(0, LoanFine::amount('2026-12-10', '2026-12-10'));
    }

    public function testFineStartsTheDayAfterTheDueDate(): void
    {
        $this->assertSame(1, LoanFine::lateDays('2026-12-10', '2026-12-11'));
        $this->assertSame(1500, LoanFine::amount('2026-12-10', '2026-12-11'));
        $this->assertSame(4500, LoanFine::amount('2026-12-10', '2026-12-13'));
    }

    public function testRecordedFineFallsBackToTheReturnDateWhenColumnIsMissing(): void
    {
        $loan = [
            'jatuh_tempo' => '2026-12-10',
            'tgl_kembali' => '2026-12-13',
        ];

        $this->assertSame(4500, LoanFine::recordedAmount($loan));
    }

    public function testRecordedFineUsesTheStoredValueWhenAvailable(): void
    {
        $loan = [
            'jatuh_tempo' => '2026-12-10',
            'tgl_kembali' => '2026-12-13',
            'denda'       => '3000',
        ];

        $this->assertSame(3000, LoanFine::recordedAmount($loan));
    }
}
