<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_are_sent_to_the_login_page(): void
    {
        foreach (['/dashboard', '/rooms', '/rooms/create', '/guests', '/bookings', '/bookings/create'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }

        $this->post('/rooms', [])->assertRedirect('/login');
        $this->post('/bookings', [])->assertRedirect('/login');
    }

    public function test_seeded_admin_can_log_in_and_out(): void
    {
        config(['hotel.admin' => ['name' => 'Admin', 'email' => 'admin@hotel.test', 'password' => 'my-secret']]);
        $this->seed(DatabaseSeeder::class);

        $admin = User::sole();
        $this->assertNotSame('my-secret', $admin->password);
        $this->assertTrue(Hash::check('my-secret', $admin->password));

        $this->post('/login', ['email' => 'admin@hotel.test', 'password' => 'my-secret'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        $this->get('/login')->assertRedirect('/dashboard');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_attempts_are_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', ['email' => 'a@b.test', 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => 'a@b.test', 'password' => 'wrong'])->assertTooManyRequests();
    }
}
