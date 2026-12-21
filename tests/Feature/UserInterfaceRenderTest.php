<?php

namespace Tests\Feature;

use App\Models\Stage;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserInterfaceRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk — DocuFIT')
            ->assertSee('Masuk ke Akun');
    }

    public function test_user_login_redirects_to_user_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('user.dashboard', absolute: false));
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_user_dashboard_renders_with_submission_data(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Perjalanan Dinas',
            'period' => 'Juni 2026',
            'notes' => 'Dokumen ujicoba dashboard.',
            'original_file_path' => 'submissions/example.pdf',
            'status' => 'in_review',
            'current_stage' => 'Cek Berkas',
        ]);

        Stage::query()->create([
            'submission_id' => $submission->id,
            'order' => 1,
            'name' => 'Cek Berkas',
            'description' => 'Tahap awal pemeriksaan.',
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/app/dashboard')
            ->assertOk()
            ->assertSee('SPJ Perjalanan Dinas')
            ->assertSee('Diproses')
            ->assertSee('Verifikasi Berkas');
    }

    public function test_user_submission_pages_render(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Kegiatan',
            'period' => 'Juni 2026',
            'notes' => 'Dokumen untuk halaman detail.',
            'original_file_path' => 'submissions/detail.pdf',
            'status' => 'pending',
            'current_stage' => null,
        ]);

        $this->actingAs($user)
            ->get('/app/submissions')
            ->assertOk()
            ->assertSee('Documents')
            ->assertSee('SPJ Kegiatan');

        $this->actingAs($user)
            ->get('/app/submissions/create')
            ->assertOk()
            ->assertSee('Upload Form Pertanggungan');

        $this->actingAs($user)
            ->get('/app/submissions/'.$submission->id)
            ->assertOk()
            ->assertSee('Document Details')
            ->assertSee('SPJ Kegiatan');
    }

    public function test_user_submission_page_renders_revision_notice_when_in_revision_status(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Kegiatan',
            'period' => 'Juni 2026',
            'notes' => 'Dokumen untuk halaman detail.',
            'original_file_path' => 'submissions/detail.pdf',
            'status' => 'revision',
            'revision_reason' => 'Perbaiki lampiran kuitansi.',
            'current_stage' => null,
        ]);

        $this->actingAs($user)
            ->get('/app/submissions/'.$submission->id)
            ->assertOk()
            ->assertSee('Ada kesalahan pada dokumen Anda, Silahkan lakukan revisi sesuai intruksi Admin')
            ->assertSee('Perbaiki lampiran kuitansi.');
    }

    public function test_admin_can_accept_submission_and_creates_five_stages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Dinas Luar',
            'no_ktn' => 'KTN/2026/001',
            'tanggal_ktn' => '2026-06-01',
            'nominal' => 1500000,
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/accept-test.pdf',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.submissions.accept', $submission))
            ->assertRedirect(route('admin.submissions.show', $submission));

        $submission->refresh();

        $this->assertEquals('in_review', $submission->status);
        $this->assertCount(5, $submission->stages);

        // Tahap pertama harus otomatis in_progress
        $firstStage = $submission->stages->firstWhere('order', 1);
        $this->assertNotNull($firstStage);
        $this->assertEquals('in_progress', $firstStage->status);
        $this->assertEquals('Verifikasi Berkas', $firstStage->name);

        // Tahap kedua sampai kelima harus pending
        for ($i = 2; $i <= 5; $i++) {
            $stage = $submission->stages->firstWhere('order', $i);
            $this->assertNotNull($stage);
            $this->assertEquals('pending', $stage->status);
        }
    }

    public function test_admin_can_reject_submission(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Perjalanan',
            'no_ktn' => 'KTN/2026/002',
            'tanggal_ktn' => '2026-06-02',
            'nominal' => 500000,
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/reject-test.pdf',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.submissions.reject', $submission), [
                'rejection_reason' => 'Dokumen tidak lengkap dan tidak sesuai persyaratan yang berlaku.',
            ])
            ->assertRedirect(route('admin.submissions.show', $submission));

        $submission->refresh();

        $this->assertEquals('rejected', $submission->status);
        $this->assertEquals('Dokumen tidak lengkap dan tidak sesuai persyaratan yang berlaku.', $submission->rejection_reason);
    }

    public function test_admin_cannot_reject_without_reason(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Tanpa Alasan',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/no-reason.pdf',
            'status' => 'pending',
        ]);

        // Tanpa rejection_reason → validasi gagal
        $this->actingAs($admin)
            ->post(route('admin.submissions.reject', $submission))
            ->assertSessionHasErrors('rejection_reason');

        // Status tetap pending
        $this->assertEquals('pending', $submission->fresh()->status);
    }

    public function test_admin_can_reject_with_short_reason(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Alasan Pendek',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/short-reason.pdf',
            'status' => 'pending',
        ]);

        // Alasan pendek (< 10 karakter) sekarang diterima
        $this->actingAs($admin)
            ->post(route('admin.submissions.reject', $submission), [
                'rejection_reason' => 'Salah',
            ])
            ->assertRedirect(route('admin.submissions.show', $submission));

        $this->assertEquals('rejected', $submission->fresh()->status);
    }

    public function test_admin_can_update_stage_status_and_description(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Update Stage',
            'no_ktn' => 'KTN/2026/003',
            'tanggal_ktn' => '2026-06-03',
            'nominal' => 2000000,
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/stage-test.pdf',
            'status' => 'in_review',
        ]);

        $stage = Stage::query()->create([
            'submission_id' => $submission->id,
            'order' => 1,
            'name' => 'Cek Berkas',
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.stages.update', $stage), [
                'status' => 'completed',
                'description' => 'Berkas telah diperiksa dan lengkap.',
            ])
            ->assertRedirect();

        $stage->refresh();

        $this->assertEquals('completed', $stage->status);
        $this->assertEquals('Berkas telah diperiksa dan lengkap.', $stage->description);
        $this->assertNotNull($stage->completed_at);
    }

    public function test_completing_all_stages_marks_submission_completed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Full Complete',
            'no_ktn' => 'KTN/2026/004',
            'tanggal_ktn' => '2026-06-04',
            'nominal' => 3000000,
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/complete-test.pdf',
            'status' => 'in_review',
        ]);

        // Buat 4 stage yang sudah selesai
        foreach (range(1, 4) as $order) {
            Stage::query()->create([
                'submission_id' => $submission->id,
                'order' => $order,
                'name' => Submission::STAGES[$order],
                'status' => 'completed',
                'started_at' => now(),
                'completed_at' => now(),
            ]);
        }

        // Stage ke-5 masih in_progress
        $lastStage = Stage::query()->create([
            'submission_id' => $submission->id,
            'order' => 5,
            'name' => Submission::STAGES[5],
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        // Admin menyelesaikan stage ke-5
        $this->actingAs($admin)
            ->patch(route('admin.stages.update', $lastStage), [
                'status' => 'completed',
                'description' => 'Dokumen selesai diproses.',
            ])
            ->assertRedirect();

        $submission->refresh();

        $this->assertEquals('completed', $submission->status);
    }

    public function test_admin_submissions_index_renders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $user = User::factory()->create(['role' => 'user']);

        Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Admin Index',
            'no_ktn' => 'KTN/2026/005',
            'tanggal_ktn' => '2026-06-05',
            'nominal' => 750000,
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/index-test.pdf',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.submissions.index'))
            ->assertOk()
            ->assertSee('Pengajuan Dokumen')
            ->assertSee('SPJ Admin Index');
    }
}
