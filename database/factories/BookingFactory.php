<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-30 days', '+30 days')->setTime(0, 0);
        $end = (clone $start)->modify('+'.random_int(1, 5).' days');

        return [
            'code' => 'TK-'.strtoupper(Str::random(6)),
            'user_id' => User::factory(),
            'start_date' => $start,
            'end_date' => $end,
            'status' => BookingStatus::Pending,
            'total_price' => 0,
            'deposit_total' => 0,
            'contact_name' => fake()->name(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => fake()->e164PhoneNumber(),
            'payment_status' => PaymentStatus::Unpaid,
        ];
    }

    public function status(BookingStatus $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }
}
