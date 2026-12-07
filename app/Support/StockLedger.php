<?php

namespace App\Support;

use App\Models\Equipment;
use App\Models\StockMovement;

class StockLedger
{
    public static function record(
        Equipment $equipment,
        string $type,
        int $qtyChange,
        ?string $reference = null,
        ?string $notes = null,
        ?int $userId = null,
    ): StockMovement {
        $equipment->refresh();

        return StockMovement::create([
            'equipment_id' => $equipment->id,
            'user_id' => $userId ?? auth()->id(),
            'type' => $type,
            'qty_change' => $qtyChange,
            'stock_after' => $equipment->total_stock,
            'reference' => $reference,
            'notes' => $notes,
        ]);
    }
}
