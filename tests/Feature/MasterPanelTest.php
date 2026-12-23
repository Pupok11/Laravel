<?php

namespace Tests\Feature;

use Tests\TestCase;

class MasterPanelTest extends TestCase
{
    public function test_only_assigned()
    {
        $this->actingAs($this->account('Master2'))->get('/master/applications?status=Assigned')->assertOk()->assertSee('Диагностика двигателя')->assertDontSee('Шиномонтаж');
    }

    public function test_cannot_skip()
    {
        $this->actingAs($this->account('Master2'))->patch('/master/applications/2/complete')->assertSessionHasErrors(['status' => 'Сначала возьмите заявку в работу']);
    }

    public function test_foreign()
    {
        $this->actingAs($this->account('Master1'))->patch('/master/applications/2/start')->assertForbidden();
        $this->patch('/master/applications/2/complete')->assertForbidden();
    }

    public function test_work()
    {
        $this->actingAs($this->account('Master2'))->patch('/master/applications/2/start')->assertRedirect();
        $this->assertDatabaseHas('applications', ['id' => 2, 'status' => 'InProgress']);
        $this->patch('/master/applications/2/complete')->assertRedirect();
        $this->assertDatabaseHas('applications', ['id' => 2, 'status' => 'Completed']);
        $this->actingAs($this->account('client2'))->get('/applications')->assertSee('Оставить отзыв');
    }
}
