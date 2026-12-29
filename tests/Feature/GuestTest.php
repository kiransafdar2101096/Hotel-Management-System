<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_guest_can_be_added_and_viewed(): void
    {
        $data = ['name' => 'Ada <b>Lovelace</b>', 'email' => 'ada@example.com', 'phone' => '+44 20 7946 0000', 'address' => '12 Square'];

        $this->get('/guests/create')->assertOk();
        $this->post('/guests', $data)->assertRedirect('/guests/'.Guest::sole()->id);
        $this->assertDatabaseHas('guests', $data);

        // assertSee() escapes the text, so this also checks HTML is not rendered.
        $this->get('/guests')->assertOk()->assertSee('Ada <b>Lovelace</b>')->assertSee('ada@example.com');
        $this->get('/guests/'.Guest::sole()->id)->assertOk()->assertSee('12 Square');
    }

    public function test_guest_input_is_validated(): void
    {
        $this->post('/guests', [])->assertSessionHasErrors(['name', 'email', 'phone', 'address']);

        $guest = Guest::factory()->create();
        $this->post('/guests', ['name' => 'B', 'email' => $guest->email, 'phone' => 'abc', 'address' => 'C'])
            ->assertSessionHasErrors(['email', 'phone']);
        $this->assertDatabaseCount('guests', 1);
    }
}
