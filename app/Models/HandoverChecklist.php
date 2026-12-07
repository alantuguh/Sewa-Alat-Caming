<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HandoverChecklist extends Model
{
    use HasFactory;

    protected $table = 'handover_checklists';

    protected $fillable = [
        'booking_id',
        'items',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'checked_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
