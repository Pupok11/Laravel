<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_role_redirects()
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        foreach ([['client1', 'Client2027', '/applications'], ['Master1', 'Master2027', '/master/applications'], ['AutoAdmin', 'Demo2027', '/admin/applications']] as [$login,$password,$path]) {
            $this->post('/login', compact('login', 'password'))->assertRedirect($path);
            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_disabled_master()
    {
        $this->account('Master1')->update(['is_active' => false]);
        $this->post('/login', ['login' => 'Master1', 'password' => 'Master2027'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }
}
