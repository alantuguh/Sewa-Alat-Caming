<?php

use App\Services\PricingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('days is inclusive of both start and end', function () {
    $service = new PricingService;

    expect($service->days(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-01')))->toBe(1)
        ->and($service->days(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-02')))->toBe(2)
        ->and($service->days(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-05')))->toBe(5);
});

test('quote sums daily rate x qty x days and separate deposit', function () {
    $service = new PricingService;

    $quote = $service->quote([
        ['daily_rate' => 50000, 'deposit_amount' => 100000, 'qty' => 2],
        ['daily_rate' => 20000, 'deposit_amount' => 25000, 'qty' => 1],
    ], Carbon::parse('2026-11-01'), Carbon::parse('2026-11-03')); // 3 hari

    expect($quote['days'])->toBe(3)
        ->and($quote['total_price'])->toBe(3 * 50000 * 2 + 3 * 20000 * 1) // 360000
        ->and($quote['deposit_total'])->toBe(2 * 100000 + 25000); // 225000
});
