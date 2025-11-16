<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'booking_date' => now()->addDays(fake()->numberBetween(1, 30)),
            'service_type' => fake()->randomElement(['Consultation', 'Haircut', 'Treatment']),
            'notes' => fake()->boolean(60) ? fake()->sentence() : null,
            'status' => 'pending',
            'created_by' => null,
        ];
    }
}
