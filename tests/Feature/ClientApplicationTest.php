<?php

namespace Tests\Feature;

use App\Models\Application;
use Tests\TestCase;

class ClientApplicationTest extends TestCase
{
    private function booking()
    {
        return ['branch_id' => 1, 'service_id' => 2, 'mark' => 'Toyota', 'model' => 'Camry', 'starts_at' => now()->addDay()->format('Y-m-d\TH:i'), 'payment_method' => 'sbp'];
    }

    public function test_client_create()
    {
        $this->actingAs($this->account('client1'))->get('/applications/create')->assertOk();
        $this->post('/applications', $this->booking() + ['master_id' => 2, 'status' => 'Completed'])->assertRedirect('/applications');
        $job = Application::latest('id')->first();
        $this->assertSame('New', $job->status->value);
        $this->assertNull($job->master_id);
        $this->assertTrue($job->car->user->is($job->user));
        $this->get('/applications')->assertOk()->assertSee('Camry')->assertDontSee('Шиномонтаж');
    }

    public function test_date()
    {
        $data = $this->booking();
        $data['starts_at'] = '2000-01-01';
        $this->actingAs($this->account('client1'))->post('/applications', $data)->assertSessionHasErrors('starts_at');
    }

    public function test_roles()
    {
        $this->actingAs($this->account('client1'))->get('/admin/applications')->assertForbidden();
        $this->get('/master/applications')->assertForbidden();
        $this->actingAs($this->account('Master1'))->post('/applications', $this->booking())->assertForbidden();
    }
}
