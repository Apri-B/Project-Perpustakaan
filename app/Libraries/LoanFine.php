<?php

namespace App\Libraries;

use DateTimeImmutable;

final class LoanFine
{
    public const RATE_PER_DAY = 1500;

    public static function lateDays(string $dueDate, ?string $asOfDate = null): int
    {
        $due = new DateTimeImmutable($dueDate);
        $asOf = new DateTimeImmutable($asOfDate ?? date('Y-m-d'));

        if ($asOf <= $due) {
            return 0;
        }

        return (int) $due->diff($asOf)->days;
    }

    public static function amount(string $dueDate, ?string $asOfDate = null): int
    {
        return self::lateDays($dueDate, $asOfDate) * self::RATE_PER_DAY;
    }
}
