<?php

namespace Tests\Feature;

use Tests\TestCase;

class RegistrationTest extends TestCase
{
    public function test_registration_always_creates_client()
    {
        $this->get('/register')->assertOk()->assertSee('Уже зарегистрированы');
        $this->post('/register', $this->profile() + ['role' => 'admin'])->assertRedirect('/applications');
        $this->assertSame('client', $this->account('Anton99')->role);
    }

    public function test_bad_profile()
    {
        $this->post('/register', ['login' => 'client1', 'full_name' => 'Alex', 'email' => 'abc', 'password' => 'x', 'phone' => '123'])->assertSessionHasErrors(['login', 'email', 'password', 'phone', 'full_name']);
    }

    public function test_login_alphabet_and_confirmation()
    {
        $data = $this->profile();
        $data['login'] = 'Русский';
        $data['password_confirmation'] = 'mismatch';
        $this->post('/register', $data)->assertSessionHasErrors(['login', 'password']);
    }
}
