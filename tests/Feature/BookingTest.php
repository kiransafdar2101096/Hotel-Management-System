<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private Room $room;

    private Guest $guest;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2030-06-01 12:00:00');
        $this->actingAs(User::factory()->create());
        $this->room = Room::factory()->create(['price_per_night' => 80.50]);
        $this->guest = Guest::factory()->create();
    }

    private function data(string $checkIn, string $checkOut, array $extra = []): array
    {
        return [
            'guest_id' => $this->guest->id,
            'room_id' => $this->room->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            ...$extra,
        ];
    }

    private function book(string $checkIn, string $checkOut, array $extra = []): Booking
    {
        $this->post('/bookings', $this->data($checkIn, $checkOut, $extra))->assertSessionHasNoErrors();

        return Booking::latest('id')->first();
    }

    public function test_booking_is_created_and_the_price_comes_from_the_server(): void
    {
        $booking = $this->book('2030-06-10', '2030-06-13', ['total_price' => 1, 'status' => 'cancelled']);

        $this->assertSame('241.50', $booking->total_price);
        $this->assertSame('confirmed', $booking->status);
        $this->get("/bookings/{$booking->id}")->assertOk()->assertSee('241.50')->assertSee($this->guest->name);
        $this->get('/bookings')->assertOk()->assertSee('10 Jun 2030');
    }

    public static function overlappingDates(): array
    {
        return [
            'same dates' => ['2030-06-10', '2030-06-15'],
            'starts before' => ['2030-06-08', '2030-06-11'],
            'ends after' => ['2030-06-14', '2030-06-20'],
            'inside' => ['2030-06-11', '2030-06-12'],
            'around' => ['2030-06-05', '2030-06-25'],
        ];
    }

    #[DataProvider('overlappingDates')]
    public function test_overlapping_booking_is_rejected(string $checkIn, string $checkOut): void
    {
        $this->book('2030-06-10', '2030-06-15');

        $this->post('/bookings', $this->data($checkIn, $checkOut))->assertSessionHasErrors('room_id');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_back_to_back_bookings_and_other_rooms_are_allowed(): void
    {
        $this->book('2030-06-10', '2030-06-15');
        $this->book('2030-06-15', '2030-06-16');
        $this->book('2030-06-09', '2030-06-10');
        $this->book('2030-06-10', '2030-06-15', ['room_id' => Room::factory()->create()->id]);

        $this->assertDatabaseCount('bookings', 4);
    }

    public function test_dates_guest_and_room_are_validated(): void
    {
        $this->post('/bookings', $this->data('2030-05-31', '2030-06-02'))->assertSessionHasErrors('check_in');
        $this->post('/bookings', $this->data('2030-06-05', '2030-06-05'))->assertSessionHasErrors('check_out');
        $this->post('/bookings', $this->data('nonsense', '2030-06-05'))->assertSessionHasErrors('check_in');
        $this->post('/bookings', [])->assertSessionHasErrors(['guest_id', 'room_id', 'check_in', 'check_out']);
        $this->post('/bookings', $this->data('2030-06-05', '2030-06-06', ['guest_id' => 999999, 'room_id' => 999999]))
            ->assertSessionHasErrors(['guest_id', 'room_id']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_room_in_maintenance_cannot_be_booked(): void
    {
        $this->room->update(['status' => 'maintenance']);

        $this->post('/bookings', $this->data('2030-06-10', '2030-06-12'))->assertSessionHasErrors('room_id');
    }

    public function test_form_lists_only_rooms_that_are_free(): void
    {
        $this->book('2030-06-10', '2030-06-15');
        $free = Room::factory()->create();
        $broken = Room::factory()->create(['status' => 'maintenance']);

        $this->get('/bookings/create')->assertOk()->assertDontSee('Available room');
        $this->assertSame([$free->id], $this->get('/bookings/create?check_in=2030-06-12&check_out=2030-06-13')
            ->assertOk()->viewData('rooms')->modelKeys());
        $this->get('/bookings/create?check_in=2030-06-12&check_out=2030-06-11')
            ->assertOk()->assertSee('must be a date after')->assertDontSee('Available room');
        $this->get('/bookings/create?check_in=2030-06-12')->assertOk()->assertSee('check out field is required');
    }

    public function test_booking_can_be_edited_and_the_price_is_recalculated(): void
    {
        $booking = $this->book('2030-06-10', '2030-06-12');

        // The booking being edited does not block its own room.
        $this->assertContains($this->room->id, $this->get("/bookings/{$booking->id}/edit")
            ->assertOk()->viewData('rooms')->modelKeys());

        $this->put("/bookings/{$booking->id}", $this->data('2030-06-11', '2030-06-15'))
            ->assertRedirect("/bookings/{$booking->id}");
        $this->assertSame('322.00', $booking->fresh()->total_price);
    }

    public function test_booking_cannot_be_moved_onto_another_booking(): void
    {
        $this->book('2030-06-10', '2030-06-12');
        $booking = $this->book('2030-06-12', '2030-06-14');

        $this->put("/bookings/{$booking->id}", $this->data('2030-06-11', '2030-06-14'))->assertSessionHasErrors('room_id');
        $this->assertSame('2030-06-12', $booking->fresh()->check_in->toDateString());
    }

    public function test_changing_only_the_guest_keeps_the_agreed_price(): void
    {
        $booking = $this->book('2030-06-10', '2030-06-12');
        $this->room->update(['price_per_night' => 500]);
        $other = Guest::factory()->create();

        $this->put("/bookings/{$booking->id}", $this->data('2030-06-10', '2030-06-12', ['guest_id' => $other->id]));

        $this->assertSame($other->id, $booking->fresh()->guest_id);
        $this->assertSame('161.00', $booking->fresh()->total_price);
    }

    public function test_cancelled_booking_frees_the_room_and_cannot_be_changed(): void
    {
        $booking = $this->book('2030-06-10', '2030-06-12');

        $this->patch("/bookings/{$booking->id}/cancel")->assertSessionHas('success');
        $this->assertSame('cancelled', $booking->fresh()->status);

        $this->book('2030-06-10', '2030-06-12');

        $this->get("/bookings/{$booking->id}/edit")->assertRedirect("/bookings/{$booking->id}");
        $this->put("/bookings/{$booking->id}", $this->data('2030-07-10', '2030-07-12'))->assertSessionHas('error');
        $this->assertSame('2030-06-10', $booking->fresh()->check_in->toDateString());
    }

    public function test_stay_in_progress_can_be_extended_but_a_finished_one_cannot(): void
    {
        $booking = $this->book('2030-06-01', '2030-06-04');

        $this->travelTo('2030-06-03 12:00:00');
        $this->put("/bookings/{$booking->id}", $this->data('2030-06-01', '2030-06-05'))->assertSessionHasNoErrors();
        $this->assertSame('2030-06-05', $booking->fresh()->check_out->toDateString());

        $this->travelTo('2030-06-05 12:00:00');
        $this->get("/bookings/{$booking->id}")->assertSee('Completed');
        $this->patch("/bookings/{$booking->id}/cancel")->assertSessionHas('error');
        $this->assertSame('confirmed', $booking->fresh()->status);
    }

    public function test_dashboard_counts_rooms_and_bookings(): void
    {
        $this->get('/dashboard')->assertOk()->assertSee('No bookings yet');

        Room::factory()->count(2)->create();
        Room::factory()->create(['status' => 'maintenance']);
        $this->book('2030-06-01', '2030-06-03');
        $cancelled = $this->book('2030-06-20', '2030-06-22');
        $this->patch("/bookings/{$cancelled->id}/cancel");

        $this->get('/dashboard')->assertOk()
            ->assertViewHas('totalRooms', 4)
            ->assertViewHas('availableRooms', 2)
            ->assertViewHas('occupiedRooms', 1)
            ->assertViewHas('maintenanceRooms', 1)
            ->assertViewHas('totalBookings', 2)
            ->assertViewHas('cancelledBookings', 1);
        $this->get('/rooms')->assertSee('Occupied');

        // On the check-out day the room is free again.
        $this->travelTo('2030-06-03 12:00:00');
        $this->get('/dashboard')->assertViewHas('occupiedRooms', 0)->assertViewHas('availableRooms', 3);
    }
}
