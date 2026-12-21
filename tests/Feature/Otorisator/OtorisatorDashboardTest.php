<?php

namespace Tests\Feature\Otorisator;

use App\Models\Signature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtorisatorDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_otorisator_kaur_can_view_dashboard(): void
    {
        $kaur = User::factory()->create([
            'role' => 'otorisator',
            'position' => 'kaur',
        ]);

        $response = $this->actingAs($kaur)->get('/otorisator/dashboard');

        $response->assertStatus(200);
    }

    public function test_otorisator_wadek2_can_view_dashboard(): void
    {
        $wadek2 = User::factory()->create([
            'role' => 'otorisator',
            'position' => 'wadek2',
        ]);

        $response = $this->actingAs($wadek2)->get('/otorisator/dashboard');

        $response->assertStatus(200);
    }

    public function test_otorisator_login_redirects_to_otorisator_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'otorisator',
            'position' => 'kaur',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('otorisator.dashboard', absolute: false));
    }

    public function test_active_signature_relation_works(): void
    {
        $user = User::factory()->create([
            'role' => 'otorisator',
            'position' => 'kaur',
        ]);

        $signature = Signature::create([
            'user_id' => $user->id,
            'name' => 'TTD Utama',
            'image_path' => 'signatures/dummy.png',
            'is_active' => true,
        ]);

        $this->assertTrue((bool) $signature->is_active);
        $this->assertNotNull($user->activeSignature);
        $this->assertEquals($signature->id, $user->activeSignature->id);
    }
}
