<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Barber;
use App\Models\Service;
use App\Models\BusinessHour;
use App\Models\WorkingSchedule;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    private $customer;
    private $barberUser;
    private $barber;
    private $service;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Seed Customer
        $this->customer = User::create([
            'name' => 'John Customer',
            'email' => 'john.cust@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        // 2. Seed Barber
        $this->barberUser = User::create([
            'name' => 'Michael Barber',
            'email' => 'michael.barb@example.com',
            'password' => bcrypt('password123'),
            'role' => 'barber',
        ]);

        $this->barber = Barber::create([
            'user_id' => $this->barberUser->id,
            'speciality' => 'Modern Cut',
            'experience' => 5,
            'rating' => 4.8,
            'status' => 'active',
        ]);

        // 3. Seed Service (60 minutes)
        $this->service = Service::create([
            'name' => 'Pangkas Rambut',
            'duration' => 60,
            'price' => 50000,
            'description' => 'Potong rambut standar premium',
        ]);

        // 4. Seed Business Hours (Monday to Sunday, 09:00 - 22:00)
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($days as $day) {
            BusinessHour::create([
                'day' => $day,
                'is_open' => true,
                'open_time' => '09:00:00',
                'close_time' => '22:00:00',
            ]);
        }

        // 5. Seed Barber Working Schedule (Monday, 09:00 - 17:00)
        WorkingSchedule::create([
            'barber_id' => $this->barber->id,
            'day' => 'Monday',
            'is_active' => true,
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
        ]);
    }

    /**
     * Test services and barbers listing API.
     */
    public function test_can_list_services_and_barbers()
    {
        $responseSvc = $this->actingAs($this->customer, 'sanctum')->getJson('/api/services');
        $responseSvc->assertStatus(200)
            ->assertJsonStructure(['services']);

        $responseBarb = $this->actingAs($this->customer, 'sanctum')->getJson('/api/barbers');
        $responseBarb->assertStatus(200)
            ->assertJsonStructure(['barbers']);
    }

    /**
     * Test slot calculation algorithm API.
     */
    public function test_can_fetch_available_slots()
    {
        // Choose a Monday (e.g. 2026-07-13 is a Monday)
        $dateStr = '2026-07-13';

        $response = $this->actingAs($this->customer, 'sanctum')->getJson("/api/barbers/{$this->barber->id}/available-slots?date={$dateStr}&service_id={$this->service->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['slots']);
        
        $slots = $response->json('slots');
        
        // Barber working schedule is 09:00 to 17:00 (8 hours = 480 mins)
        // Service duration = 60 mins. Spacing interval is 30 mins.
        // Slots should start at 09:00 and end by 16:00 (since 16:00 + 60 mins = 17:00, which is end of work schedule).
        // Let's verify slot 09:00 is in there.
        $has09 = collect($slots)->contains('time', '09:00');
        $has16 = collect($slots)->contains('time', '16:00');
        $has1630 = collect($slots)->contains('time', '16:30'); // Should be false because 16:30 + 60 min goes past 17:00

        $this->assertTrue($has09);
        $this->assertTrue($has16);
        $this->assertFalse($has1630);
    }

    /**
     * Test booking creation and overlap logic.
     */
    public function test_can_create_booking_successfully()
    {
        // Monday 2026-07-13
        $dateStr = '2026-07-13';
        $timeStr = '10:00'; // 10:00 - 11:00

        $response = $this->actingAs($this->customer, 'sanctum')->postJson('/api/bookings', [
            'barber_id' => $this->barber->id,
            'service_id' => $this->service->id,
            'booking_date' => $dateStr,
            'booking_time' => $timeStr,
            'notes' => 'Tolong agak tipis',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'booking' => ['id', 'booking_code', 'customer_name', 'barber_name', 'service_name', 'booking_date', 'booking_time', 'end_time']
            ]);

        $this->assertDatabaseHas('bookings', [
            'customer_id' => $this->customer->id,
            'barber_id' => $this->barber->id,
            'booking_date' => '2026-07-13 00:00:00',
            'booking_time' => '10:00',
            'end_time' => '11:00:00',
            'status' => 'Confirmed'
        ]);
    }

    /**
     * Test validation overlap constraints.
     */
    public function test_cannot_book_overlapping_slots()
    {
        // Monday 2026-07-13
        $dateStr = '2026-07-13';
        
        // 1. Create a booking at 10:00 (10:00 - 11:00)
        Booking::create([
            'booking_code' => 'BK-12345',
            'customer_id' => $this->customer->id,
            'barber_id' => $this->barber->id,
            'service_id' => $this->service->id,
            'service_name' => $this->service->name,
            'service_duration' => $this->service->duration,
            'service_price' => $this->service->price,
            'barber_name' => $this->barberUser->name,
            'customer_name' => $this->customer->name,
            'booking_date' => $dateStr,
            'booking_time' => '10:00:00',
            'end_time' => '11:00:00',
            'status' => 'Confirmed',
        ]);

        // 2. Try to book a slot that overlaps (e.g. 10:30 - 11:30)
        $response = $this->actingAs($this->customer, 'sanctum')->postJson('/api/bookings', [
            'barber_id' => $this->barber->id,
            'service_id' => $this->service->id,
            'booking_date' => $dateStr,
            'booking_time' => '10:30',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['booking_time']);
    }

    /**
     * Test booking cancellation.
     */
    public function test_can_cancel_booking()
    {
        // Monday 2026-07-13
        $dateStr = '2026-07-13';

        $booking = Booking::create([
            'booking_code' => 'BK-CANC',
            'customer_id' => $this->customer->id,
            'barber_id' => $this->barber->id,
            'service_id' => $this->service->id,
            'service_name' => $this->service->name,
            'service_duration' => $this->service->duration,
            'service_price' => $this->service->price,
            'barber_name' => $this->barberUser->name,
            'customer_name' => $this->customer->name,
            'booking_date' => $dateStr,
            'booking_time' => '10:00:00',
            'end_time' => '11:00:00',
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($this->customer, 'sanctum')->deleteJson("/api/bookings/{$booking->id}");

        $response->assertStatus(200)
            ->assertJsonFragment([
                'status' => 'Cancelled'
            ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'Cancelled'
        ]);
    }
}
