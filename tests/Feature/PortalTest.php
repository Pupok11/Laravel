<?php

namespace Tests\Feature;

use App\Models\Booking;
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

    public function test_booking_and_review(): void
    {
        $this->seed();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner)->get('/booking')->assertOk()->assertSee('Аудитория');
        $this->post('/booking', ['conference_date' => '2000-01-01'])->assertSessionHasErrors(['room_id', 'conference_date', 'payment_method']);
        foreach (['cash', 'sbp'] as $method) {
            $this->post('/booking', ['room_id' => Room::first()->id, 'conference_date' => today()->toDateString(), 'payment_method' => $method, 'user_id' => $other->id, 'status' => 'Завершено'])->assertRedirect('/profile');
        }
        $this->assertCount(2, $owner->bookings);
        $booking = Booking::first();
        $this->assertSame('Новая', $booking->status);
        $url = '/bookings/'.$booking->id.'/review';
        $review = ['content' => 'Отличный зал'];
        $this->get('/profile')->assertOk()->assertSee('Аудитория');
        $this->post($url, $review)->assertSessionHasErrors('review');
        $this->actingAs($other)->get('/profile')->assertOk()->assertDontSee('Аудитория');
        $this->get('/admin')->assertForbidden();
        $path = '/admin/'.$booking->id;
        $this->patch($path, ['status' => 'Завершено'])->assertForbidden();
        $this->post('/logout');
        $this->get('/admin/login')->assertOk();
        $this->post('/login', ['login' => 'Conf2027', 'password' => 'Demo77'])->assertRedirect('/admin');
        $this->get('/admin?search='.urlencode($owner->login))->assertOk()->assertSee($owner->login);
        $this->patch($path, ['status' => 'bad'])->assertSessionHasErrors('status');
        foreach (['Мероприятие назначено', 'Завершено'] as $status) {
            $this->patch($path, ['status' => $status])->assertRedirect();
            $this->assertSame($status, $booking->refresh()->status);
        }
        $this->actingAs($other)->post($url, $review)->assertForbidden();
        $this->actingAs($owner)->get('/profile')->assertOk();
        $this->post($url, $review)->assertRedirect('/profile');
        $this->post($url, $review)->assertSessionHasErrors('review');
        $this->get('/profile')->assertSee('Отличный зал');
    }
}
