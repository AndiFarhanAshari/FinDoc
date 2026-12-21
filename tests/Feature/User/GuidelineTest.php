<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuidelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_guidelines_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('user.guidelines.index'));

        $response->assertStatus(200);
        $response->assertViewIs('user.guidelines.index');
        $response->assertSee('Syarat Umum Pertanggungan Kuitansi');
        $response->assertSee('Pertanggungan Kuitansi');
        $response->assertSee('Honor Dosen LB');
    }

    public function test_unauthenticated_user_cannot_access_guidelines_page(): void
    {
        $response = $this->get(route('user.guidelines.index'));

        $response->assertRedirect(route('login'));
    }
}
