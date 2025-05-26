<?php
declare(strict_types=1);

namespace App\Helpers;

class TotalsCalculator
{
    /**
     * Calculate net total, total income, and total expense from an array of transactions.
     *
     * @param array<int, array<string,mixed>> $transactions
     *    Each row must have an 'amount' key (float|string).
     *
     * @return array{netTotal: float, totalIncome: float, totalExpense: float}
     */
    public static function fromRows(array $rows): array
    {
        $totals = [
            'netTotal'     => 0.0,
            'totalIncome'  => 0.0,
            'totalExpense' => 0.0,
        ];

        foreach ($rows as $r) {
            // Ensure we have a numeric amount
            $amt = isset($r['amount'])
                ? (float) $r['amount']
                : 0.0;

            $totals['netTotal'] += $amt;

            if ($amt >= 0) {
                $totals['totalIncome'] += $amt;
            } else {
                $totals['totalExpense'] += $amt;
            }
        }

        return $totals;
    }
}
