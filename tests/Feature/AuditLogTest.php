<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Submission;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    // ---- Helper ----

    private function makeInReviewSubmission(User $user): Submission
    {
        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test',
            'no_ktn' => 'KTN-001',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 1000000,
            'period' => 'Agustus 2026',
            'status' => 'in_review',
        ]);

        foreach (Submission::STAGES as $order => $name) {
            $submission->stages()->create([
                'order' => $order,
                'name' => $name,
                'status' => $order === 1 ? 'in_progress' : 'pending',
                'started_at' => $order === 1 ? now() : null,
            ]);
        }

        return $submission;
    }

    // ---- AuditLogService unit tests ----

    public function test_audit_log_service_creates_log_entry(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->makeInReviewSubmission($user);

        $this->actingAs($admin);

        AuditLogService::log(
            action: 'status_changed',
            description: 'Status berubah dari "Menunggu" menjadi "Diproses".',
            submissionId: $submission->id,
            oldValues: ['status' => 'pending'],
            newValues: ['status' => 'in_review'],
        );

        $this->assertDatabaseHas('audit_logs', [
            'submission_id' => $submission->id,
            'action' => 'status_changed',
            'user_id' => $admin->id,
        ]);
    }

    public function test_submission_observer_creates_audit_log_on_status_change(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->makeInReviewSubmission($user);

        // Acting as admin and reject triggers the SubmissionObserver
        $this->actingAs($admin)->post(route('admin.submissions.reject', $submission), [
            'rejection_reason' => 'Berkas tidak lengkap.',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'submission_id' => $submission->id,
            'action' => 'status_changed',
        ]);

        $log = AuditLog::where('submission_id', $submission->id)
            ->where('action', 'status_changed')
            ->first();

        $this->assertNotNull($log);
        $this->assertStringContainsString('Ditolak', $log->description);
    }

    public function test_submission_observer_logs_creation(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->post(route('user.submissions.store'), [
            'document_type' => 'SPJ Honor',
            'no_ktn' => 'KTN-TEST-999',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 500000,
            'period' => 'Agustus 2026',
        ]);

        $submission = Submission::where('no_ktn', 'KTN-TEST-999')->first();
        $this->assertNotNull($submission);

        $this->assertDatabaseHas('audit_logs', [
            'submission_id' => $submission->id,
            'action' => 'submission_created',
        ]);
    }

    public function test_completed_at_is_set_when_all_stages_completed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->makeInReviewSubmission($user);

        $this->actingAs($admin)->post(route('admin.submissions.shortcut-stage', $submission), [
            'stage_order' => 5,
        ]);

        $fresh = $submission->fresh();
        $this->assertEquals('completed', $fresh->status);
        $this->assertNotNull($fresh->completed_at);
        $this->assertNotNull($fresh->total_processing_hours);
        $this->assertGreaterThanOrEqual(0, $fresh->total_processing_hours);
    }

    public function test_audit_log_model_has_correct_action_labels(): void
    {
        $log = new AuditLog(['action' => 'submission_created']);
        $this->assertEquals('Pengajuan Dibuat', $log->actionLabel());

        $log->action = 'status_changed';
        $this->assertEquals('Status Berubah', $log->actionLabel());

        $log->action = 'file_downloaded';
        $this->assertEquals('Berkas Diunduh', $log->actionLabel());
    }

    // ---- Secure Download tests ----

    public function test_user_cannot_download_file_from_another_users_submission(): void
    {
        Storage::fake('private');

        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);

        $submission = $this->makeInReviewSubmission($user1);

        $this->actingAs($user2)
            ->get(route('user.submissions.download-file', [$submission, 'attachment:0']))
            ->assertForbidden();
    }

    public function test_admin_can_access_download_route_for_any_submission(): void
    {
        Storage::fake('private');

        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test',
            'no_ktn' => 'KTN-DL-01',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 100000,
            'period' => 'Agustus 2026',
            'status' => 'in_review',
            'attachment_files' => [
                ['path' => 'submissions/attachments/1/test.pdf', 'original_name' => 'test.pdf', 'size' => 1024, 'mime' => 'application/pdf'],
            ],
        ]);

        // Create the fake file in private storage
        Storage::disk('private')->put('submissions/attachments/1/test.pdf', 'fake content');

        $this->actingAs($admin)
            ->get(route('admin.submissions.download-file', [$submission, 'attachment:0']))
            ->assertOk();
    }

    public function test_submission_policy_allows_owner_to_download(): void
    {
        Storage::fake('private');

        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test',
            'no_ktn' => 'KTN-OWN-01',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 100000,
            'period' => 'Agustus 2026',
            'status' => 'in_review',
            'attachment_files' => [
                ['path' => 'submissions/attachments/99/owner.pdf', 'original_name' => 'owner.pdf', 'size' => 512, 'mime' => 'application/pdf'],
            ],
        ]);

        Storage::disk('private')->put('submissions/attachments/99/owner.pdf', 'fake content');

        $this->actingAs($user)
            ->get(route('user.submissions.download-file', [$submission, 'attachment:0']))
            ->assertOk();
    }
}
