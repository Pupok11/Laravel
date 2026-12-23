<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    protected function account($login)
    {
        return User::where('login', $login)->firstOrFail();
    }

    protected function profile()
    {
        return ['login' => 'Anton99', 'full_name' => 'Антон Иванов', 'email' => 'anton@example.test', 'phone' => '8(900)111-22-33', 'password' => 'secret123', 'password_confirmation' => 'secret123'];
    }
}
