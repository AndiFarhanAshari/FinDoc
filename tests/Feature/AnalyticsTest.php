<?php

namespace Tests\Feature;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_analytics_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        // Create completed submission
        Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Kegiatan',
            'no_ktn' => 'KTN-ANL-001',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 5000000,
            'period' => 'Agustus 2026',
            'status' => 'completed',
            'completed_at' => now(),
            'total_processing_hours' => 24.5,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.analytics.index'))
            ->assertOk()
            ->assertViewIs('admin.analytics.index')
            ->assertViewHas(['totalCompleted', 'totalNominal', 'avgNominal', 'unitStats']);
    }

    public function test_non_admin_cannot_access_analytics_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.analytics.index'))
            ->assertForbidden();
    }

    public function test_admin_can_export_completed_submissions_csv(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user', 'name' => 'D3 Sistem Informasi']);

        Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'Honorarium Narasumber',
            'no_ktn' => 'KTN-EXP-001',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 3000000,
            'period' => 'Agustus 2026',
            'status' => 'completed',
            'completed_at' => now(),
            'total_processing_hours' => 12.0,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.analytics.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Rekapitulasi_Dokumen_Selesai', $response->headers->get('content-disposition'));
    }
}
