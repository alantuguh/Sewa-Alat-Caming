<?php

namespace App\Models;

use App\Enums\EquipmentCondition;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConditionReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'equipment_id',
        'equipment_condition',
        'qty',
        'note',
        'replacement_fee',
        'reported_by',
    ];

    protected function casts(): array
    {
        return [
            'equipment_condition' => EquipmentCondition::class,
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
