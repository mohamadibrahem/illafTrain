<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_creates_booking_and_links_authenticated_user(): void
    {
        $staff = User::factory()->staff()->create();

        Sanctum::actingAs($staff);

        $payload = [
            'customer_name' => 'Ahmed Ali',
            'phone' => '+201234567890',
            'booking_date' => Carbon::now()->addDay()->format('Y-m-d H:i:s'),
            'service_type' => 'Haircut',
            'notes' => 'Please be on time',
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.customer_name', 'Ahmed Ali');

        $this->assertDatabaseHas('bookings', [
            'customer_name' => 'Ahmed Ali',
            'created_by' => $staff->id,
            'status' => 'pending',
        ]);
    }

    public function test_api_returns_validation_errors_for_invalid_payload(): void
    {
        $payload = [
            'customer_name' => '',
            'phone' => '',
            'booking_date' => Carbon::now()->subDay()->format('Y-m-d H:i:s'),
            'service_type' => '',
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['customer_name', 'phone', 'booking_date', 'service_type']]);
    }
}
