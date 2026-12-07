<?php

namespace App\Services;

use Carbon\CarbonInterface;

class PricingService
{
    /**
     * Jumlah hari sewa, inklusif (start dan end sama-sama dihitung).
     */
    public function days(CarbonInterface $start, CarbonInterface $end): int
    {
        return (int) $start->clone()->startOfDay()->diffInDays($end->clone()->startOfDay()) + 1;
    }

    /**
     * Total harga sewa: hari (inklusif) x tarif harian x qty, untuk setiap baris.
     *
     * @param  array<int, array{daily_rate: int, qty: int}>  $lines
     */
    public function lineTotal(int $dailyRate, int $qty, int $days): int
    {
        return $dailyRate * $qty * $days;
    }

    /**
     * Ringkasan harga untuk kumpulan baris item.
     *
     * @param  iterable<array{daily_rate: int, deposit_amount: int, qty: int}>  $lines
     * @return array{days: int, total_price: int, deposit_total: int}
     */
    public function quote(iterable $lines, CarbonInterface $start, CarbonInterface $end): array
    {
        $days = $this->days($start, $end);

        $totalPrice = 0;
        $depositTotal = 0;

        foreach ($lines as $line) {
            $totalPrice += $this->lineTotal((int) $line['daily_rate'], (int) $line['qty'], $days);
            $depositTotal += (int) $line['deposit_amount'] * (int) $line['qty'];
        }

        return [
            'days' => $days,
            'total_price' => $totalPrice,
            'deposit_total' => $depositTotal,
        ];
    }
}
