<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_login(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
        $this->post('/register', ['phone' => '123', 'full_name' => 'John'])->assertSessionHasErrors(['phone', 'full_name']);
        $login = ['login' => 'Artem123', 'password' => 'Secret123'];
        $this->post('/register', $login + ['phone' => '8(999)123-45-67', 'full_name' => 'Артём Иванов', 'email' => 'artem@example.org', 'role' => 'admin'])->assertRedirect('/login');
        $this->assertDatabaseHas('users', ['login' => 'Artem123', 'role' => 'user']);
        $this->post('/login', $login)->assertRedirect('/profile');
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_booking(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $this->get('/booking')->assertRedirect('/login');
        $this->actingAs($user)->get('/booking')->assertOk()->assertSee('Аудитория');
        $this->post('/booking', [])->assertSessionHasErrors(['room_id', 'conference_date', 'payment_method']);
        $this->post('/booking', [
            'room_id' => Room::first()->id,
            'conference_date' => today()->toDateString(),
            'payment_method' => 'cash',
        ])->assertRedirect('/profile');
        $this->get('/profile')->assertOk()->assertSee('Заявка успешно отправлена!');
        $this->assertDatabaseHas('bookings', ['user_id' => $user->id, 'status' => 'Новая']);
        $this->get('/admin')->assertNotFound();
    }
}
