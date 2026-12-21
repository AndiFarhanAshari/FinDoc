<?php

namespace Tests\Feature\Admin;

use App\Models\Stage;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionCancelRejectionTest extends TestCase
{
    use RefreshDatabase;

    private function rejectedPendingSubmission(User $user): Submission
    {
        return Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test Pending Rejected',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'rejected',
            'rejection_reason' => 'Dokumen tidak memenuhi syarat',
        ]);
    }

    private function rejectedStageSubmission(User $user): Submission
    {
        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test Stage Rejected',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'rejected',
        ]);

        Stage::query()->create([
            'submission_id' => $submission->id,
            'order' => 1,
            'name' => 'Cek Berkas',
            'status' => 'completed',
            'started_at' => now(),
            'completed_at' => now(),
        ]);

        Stage::query()->create([
            'submission_id' => $submission->id,
            'order' => 2,
            'name' => 'TTD KAUR SDM FIT',
            'status' => 'rejected',
            'started_at' => now(),
        ]);

        return $submission;
    }

    public function test_admin_can_cancel_pending_submission_rejection(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->rejectedPendingSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.cancel-rejection', $submission))
            ->assertRedirect(route('admin.submissions.show', $submission));

        $fresh = $submission->fresh();
        $this->assertEquals('pending', $fresh->status);
        $this->assertNull($fresh->rejection_reason);
    }

    public function test_admin_can_cancel_stage_submission_rejection(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->rejectedStageSubmission($user);

        $rejectedStage = $submission->stages()->where('status', 'rejected')->first();
        $this->assertNotNull($rejectedStage);

        $this->actingAs($admin)
            ->post(route('admin.submissions.cancel-rejection', $submission))
            ->assertRedirect(route('admin.submissions.show', $submission));

        $fresh = $submission->fresh();
        $this->assertEquals('in_review', $fresh->status);
        $this->assertEquals('in_progress', $rejectedStage->fresh()->status);
    }

    public function test_admin_can_cancel_in_review_submission_rejection(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        // Submission yang sudah in_review (punya stages) lalu ditolak di level submission
        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test In Review Rejected',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'rejected',
            'rejection_reason' => 'Ditolak oleh admin',
        ]);

        // Buat stages seperti ketika sudah in_review — tidak ada yang status 'rejected'
        Stage::query()->create([
            'submission_id' => $submission->id,
            'order' => 1,
            'name' => 'Verifikasi Berkas',
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.submissions.cancel-rejection', $submission))
            ->assertRedirect(route('admin.submissions.show', $submission));

        $fresh = $submission->fresh();
        $this->assertEquals('in_review', $fresh->status);
        $this->assertNull($fresh->rejection_reason);
    }

    public function test_non_admin_cannot_cancel_rejection(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->rejectedPendingSubmission($user);

        $this->actingAs($user)
            ->post(route('admin.submissions.cancel-rejection', $submission))
            ->assertForbidden();

        $this->assertEquals('rejected', $submission->fresh()->status);
    }
}
