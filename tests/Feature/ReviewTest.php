<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReviewTest extends TestCase
{
    private function review($id, $rating = 5)
    {
        return $this->post("/applications/$id/review", ['rating' => $rating, 'text' => 'Машина как новая']);
    }

    public function test_one_review()
    {
        $this->actingAs($this->account('client1'));
        $this->review(4)->assertRedirect();
        $this->review(4)->assertForbidden();
        $this->assertDatabaseCount('reviews', 1);
        $this->get('/applications')->assertSee('Машина как новая')->assertDontSee('Оставить отзыв');
    }

    public function test_foreign()
    {
        $this->actingAs($this->account('client2'));
        $this->review(4)->assertForbidden();
    }

    public function test_unfinished()
    {
        $this->actingAs($this->account('client1'));
        $this->review(1)->assertForbidden();
    }

    public function test_rating()
    {
        $this->actingAs($this->account('client1'));
        $this->review(4, 6)->assertSessionHasErrors('rating');
    }
}
