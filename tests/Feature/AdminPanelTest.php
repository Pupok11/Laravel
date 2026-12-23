<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->account('AutoAdmin'));
    }

    public function test_filters()
    {
        $this->get('/admin/applications')->assertOk()->assertSee('Замена масла')->assertSee('Шиномонтаж');
        $this->get('/admin/applications?status=New&service_id=1&user_id=6&from=2020-01-01&to=2099-01-01')->assertSee('Замена масла')->assertDontSee('№ 2 ·');
        $this->get('/admin/applications?master_id=3')->assertSee('№ 2 ·')->assertDontSee('№ 1 ·');
    }

    public function test_assign_remove()
    {
        $this->patch('/admin/applications/1/assign', ['master_id' => 2])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('applications', ['id' => 1, 'master_id' => 2, 'status' => 'Assigned']);
        $this->patch('/admin/applications/1/status', ['status' => 'New']);
        $this->assertDatabaseHas('applications', ['id' => 1, 'master_id' => null, 'status' => 'New']);
    }

    public function test_forbidden_assignments()
    {
        $this->patch('/admin/applications/1/assign', ['master_id' => 6])->assertSessionHasErrors('master_id');
        $this->patch('/admin/masters/2/toggle');
        $this->patch('/admin/applications/1/assign', ['master_id' => 2])->assertSessionHasErrors('master_id');
    }

    public function test_manual_close()
    {
        $this->patch('/admin/applications/1/status', ['status' => 'Completed', 'comment' => 'Причина'])->assertSessionHasErrors('status');
        $this->patch('/admin/applications/2/status', ['status' => 'Completed'])->assertSessionHasErrors('status');
        $this->patch('/admin/applications/2/status', ['status' => 'Completed', 'comment' => 'Готово']);
        $this->assertDatabaseHas('applications', ['id' => 2, 'status' => 'Completed', 'comment' => 'Готово']);
    }

    public function test_staff()
    {
        $this->get('/admin/masters')->assertOk();
        $this->get('/admin/masters/create')->assertOk();
        $this->post('/admin/masters', $this->profile() + ['services' => [1, 2]])->assertRedirect('/admin/masters');
        $user = $this->account('Anton99');
        $this->assertSame('master', $user->role);
        $this->assertCount(2, $user->services);
        $this->patch("/admin/masters/$user->id/services", ['services' => [3]]);
        $this->assertSame([3], $user->fresh()->services->modelKeys());
        $this->patch("/admin/masters/$user->id/toggle");
        $this->assertFalse($user->fresh()->is_active);
    }

    public function test_catalog()
    {
        $this->post('/admin/catalog/users')->assertNotFound();
        $this->get('/admin/catalog')->assertOk();
        $this->post('/admin/catalog/services', ['name' => 'Мойка', 'duration_minutes' => 25, 'price' => 900])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('services', ['name' => 'Мойка']);
        $this->delete('/admin/catalog/services/6');
        $this->assertDatabaseMissing('services', ['name' => 'Мойка']);
        $this->post('/admin/catalog/branches/1', ['name' => 'Запад', 'address' => 'Дом 2']);
        $this->assertDatabaseHas('branches', ['id' => 1, 'name' => 'Запад']);
        $this->delete('/admin/catalog/branches/1')->assertSessionHasErrors('name');
        $this->delete('/admin/catalog/services/1')->assertSessionHasErrors('name');
    }
}
