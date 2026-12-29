<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_is_public_and_shows_the_lowest_price_per_type(): void
    {
        $this->get('/')->assertOk()->assertSee('Admin login')->assertDontSee('per night');

        Room::factory()->create(['type' => 'Double', 'price_per_night' => 120]);
        Room::factory()->create(['type' => 'Double', 'price_per_night' => 95.5]);

        $this->get('/')->assertSee('95.50')->assertDontSee('120.00');
        $this->actingAs(User::factory()->create())->get('/')->assertOk()->assertDontSee('Admin login');
    }
}
