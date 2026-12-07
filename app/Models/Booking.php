<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\CancellationStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'start_date',
        'end_date',
        'status',
        'total_price',
        'deposit_total',
        'contact_name',
        'contact_email',
        'contact_phone',
        'payment_status',
        'voucher_id',
        'discount_amount',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => BookingStatus::class,
            'payment_status' => PaymentStatus::class,
            'discount_amount' => 'integer',
        ];
    }

    /**
     * Rute reservasi memakai kode booking (TK-XXXXXX), bukan id numerik.
     */
    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function cancellationRequests(): HasMany
    {
        return $this->hasMany(CancellationRequest::class);
    }

    public function pendingCancellation(): HasOne
    {
        return $this->hasOne(CancellationRequest::class)
            ->where('status', CancellationStatus::Pending);
    }

    public function cancellationRequest(): HasOne
    {
        return $this->hasOne(CancellationRequest::class)->latestOfMany();
    }

    public function conditionReports(): HasMany
    {
        return $this->hasMany(ConditionReport::class);
    }

    public function checklist(): HasOne
    {
        return $this->hasOne(HandoverChecklist::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function payableTotal(): int
    {
        return max(0, (int) $this->total_price - (int) $this->discount_amount);
    }

    public function scopeOverlapping($query, string $start, string $end)
    {
        return $query->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start);
    }
}
