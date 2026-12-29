<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_room_can_be_added_viewed_edited_and_deleted(): void
    {
        $data = ['room_number' => '101', 'type' => 'Single', 'price_per_night' => '49.50', 'status' => 'available'];

        $this->get('/rooms/create')->assertOk();
        $this->post('/rooms', $data)->assertRedirect('/rooms');
        $room = Room::sole();

        $this->get('/rooms')->assertOk()->assertSee('101')->assertSee('49.50');
        $this->get("/rooms/{$room->id}")->assertOk()->assertSee('Room 101');
        $this->get("/rooms/{$room->id}/edit")->assertOk()->assertSee('value="101"', false);

        // Keeping the same room number is allowed when editing.
        $this->put("/rooms/{$room->id}", [...$data, 'type' => 'Deluxe'])->assertRedirect("/rooms/{$room->id}");
        $this->assertSame('Deluxe', $room->fresh()->type);

        $this->delete("/rooms/{$room->id}")->assertRedirect('/rooms');
        $this->assertDatabaseCount('rooms', 0);
    }

    public function test_room_input_is_validated(): void
    {
        Room::factory()->create(['room_number' => '101']);

        $this->post('/rooms', ['room_number' => '101', 'type' => 'Castle', 'price_per_night' => '-5', 'status' => 'occupied'])
            ->assertSessionHasErrors(['room_number', 'type', 'price_per_night', 'status']);
        $this->assertDatabaseCount('rooms', 1);
    }

    public function test_room_with_bookings_cannot_be_deleted(): void
    {
        $room = Room::factory()->create();
        Booking::create([
            'guest_id' => Guest::factory()->create()->id, 'room_id' => $room->id,
            'check_in' => today(), 'check_out' => today()->addDay(), 'total_price' => 100,
        ]);

        $this->delete("/rooms/{$room->id}")->assertSessionHas('error');
        $this->assertModelExists($room);
    }

    public function test_room_list_is_split_into_pages(): void
    {
        Room::factory()->count(11)->create();

        $this->get('/rooms')->assertSee('Page 1 of 2');
        $this->get('/rooms?page=2')->assertOk()->assertSee('Page 2 of 2');
    }
}
