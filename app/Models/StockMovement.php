<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'equipment_id',
        'user_id',
        'type',
        'qty_change',
        'stock_after',
        'reference',
        'notes',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'adjustment' => 'Penyesuaian',
            'damaged' => 'Rusak',
            'lost' => 'Hilang',
            'returned' => 'Kembali',
            'manual' => 'Manual',
            default => ucfirst($this->type),
        };
    }
}
