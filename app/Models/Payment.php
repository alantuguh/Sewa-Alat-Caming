<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentTransactionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'method',
        'amount',
        'status',
        'provider_ref',
        'proof_path',
        'confirmed_by',
        'confirmed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'method' => PaymentMethod::class,
            'status' => PaymentTransactionStatus::class,
            'confirmed_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public static function methodLabel(string|PaymentMethod $method): string
    {
        $method = $method instanceof PaymentMethod ? $method->value : (string) $method;

        return match ($method) {
            'sandbox' => 'Bayar Sekarang (Sandbox)',
            'transfer' => 'Transfer Bank',
            'cash' => 'Bayar Tunai',
            default => ucfirst($method),
        };
    }
}
