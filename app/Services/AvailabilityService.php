<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Equipment;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class AvailabilityService
{
    /**
     * Total unit yang sudah terreservasi untuk alat tertentu pada rentang tanggal (inklusif).
     * Hanya booking pending/confirmed yang dihitung.
     */
    public function reservedQty(Equipment $equipment, string $start, string $end): int
    {
        // PostgreSQL menolak FOR UPDATE pada query agregat (SUM).
        // Kunci baris dulu tanpa agregat, baru jumlahkan di PHP.
        $rows = DB::table('booking_items')
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->where('booking_items.equipment_id', $equipment->id)
            ->whereIn('bookings.status', [BookingStatus::Pending->value, BookingStatus::Confirmed->value])
            ->whereDate('bookings.start_date', '<=', $end)
            ->whereDate('bookings.end_date', '>=', $start)
            ->select('booking_items.qty')
            ->lockForUpdate()
            ->get();

        return (int) $rows->sum('qty');
    }

    /**
     * Stok tersedia pada rentang tanggal tertentu.
     */
    public function available(Equipment $equipment, string|CarbonInterface $start, string|CarbonInterface $end): int
    {
        $reserved = $this->reservedQty($equipment, $this->toDate($start), $this->toDate($end));

        return max(0, $equipment->total_stock - $reserved);
    }

    /**
     * Stok tersedia untuk kumpulan alat sekaligus (menghindari N+1 pada katalog).
     * Nilai dihitung dalam satu query agregat per rentang.
     *
     * @param  iterable<Equipment>  $equipment
     * @return array<int, int> equipment id => stok tersedia
     */
    public function availableForMany(iterable $equipment, string|CarbonInterface $start, string|CarbonInterface $end): array
    {
        $items = collect($equipment);
        if ($items->isEmpty()) {
            return [];
        }

        $start = $this->toDate($start);
        $end = $this->toDate($end);

        $reserved = DB::table('booking_items')
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->whereIn('booking_items.equipment_id', $items->pluck('id'))
            ->whereIn('bookings.status', [BookingStatus::Pending->value, BookingStatus::Confirmed->value])
            ->whereDate('bookings.start_date', '<=', $end)
            ->whereDate('bookings.end_date', '>=', $start)
            ->selectRaw('booking_items.equipment_id as equipment_id, SUM(booking_items.qty) as qty')
            ->groupBy('booking_items.equipment_id')
            ->pluck('qty', 'equipment_id');

        return $items->mapWithKeys(function (Equipment $item) use ($reserved) {
            return [$item->id => max(0, $item->total_stock - (int) ($reserved[$item->id] ?? 0))];
        })->all();
    }

    private function toDate(string|CarbonInterface $date): string
    {
        return $date instanceof CarbonInterface ? $date->toDateString() : $date;
    }
}
