<?php

namespace Tests\Feature;

use App\Models\Application;
use Tests\TestCase;

class ModelRelationsTest extends TestCase
{
    public function test_booking_to_review()
    {
        $client = $this->account('client1');
        $master = $this->account('Master1');
        $this->actingAs($client)->post('/applications', [
            'branch_id' => 1, 'service_id' => 1, 'mark' => 'Kia', 'model' => 'Rio',
            'starts_at' => today()->addDay()->setTime(12, 30)->format('Y-m-d\TH:i'),
            'payment_method' => 'cash',
        ])->assertSessionHasNoErrors();
        $job = Application::latest('id')->first();
        $this->assertTrue($job->car->applications->contains($job));
        $this->assertTrue($job->service->masters->contains($master));
        $this->actingAs($this->account('AutoAdmin'))->patch("/admin/applications/$job->id/assign", ['master_id' => $master->id])->assertSessionHasNoErrors();
        $this->actingAs($master)->get('/master/applications')->assertSee('Kia Rio');
        $this->patch("/master/applications/$job->id/start")->assertSessionHasNoErrors();
        $this->patch("/master/applications/$job->id/complete")->assertSessionHasNoErrors();
        $this->actingAs($client)->post("/applications/$job->id/review", ['rating' => 5, 'text' => 'Масло заменили вовремя'])->assertSessionHasNoErrors();
        $this->assertTrue($job->review->user->is($client));
        $this->assertTrue($job->review->application->is($job));
    }
}
