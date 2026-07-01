<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MailControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function authorized_user_can_see_inbox()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->getJson('/api/inbox');

        $response->assertStatus(200);
    }

    /** @test */
    public function guests_cannot_see_inbox()
    {
        $response = $this->getJson('/api/inbox');

        $response->assertStatus(401);
    }
}