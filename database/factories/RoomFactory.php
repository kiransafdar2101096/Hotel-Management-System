<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Used by the automated tests only.
 *
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'room_number' => (string) fake()->unique()->numberBetween(100, 9999),
            'type' => 'Double',
            'price_per_night' => 100,
            'status' => 'available',
        ];
    }
}
