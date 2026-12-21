<?php

namespace Tests\Feature\Admin;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionCancelRevisionTest extends TestCase
{
    use RefreshDatabase;

    private function revisionSubmission(User $user): Submission
    {
        return Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test Revision',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'revision',
            'revision_reason' => 'Dokumen perlu diperbaiki',
        ]);
    }

    public function test_admin_can_cancel_revision(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->revisionSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.cancel-revision', $submission))
            ->assertRedirect(route('admin.submissions.show', $submission));

        $fresh = $submission->fresh();
        $this->assertEquals('in_review', $fresh->status);
        $this->assertNull($fresh->revision_reason);
    }

    public function test_admin_cannot_cancel_revision_if_not_revision_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'in_review',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.submissions.cancel-revision', $submission))
            ->assertStatus(422);

        $this->assertEquals('in_review', $submission->fresh()->status);
    }

    public function test_non_admin_cannot_cancel_revision(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->revisionSubmission($user);

        $this->actingAs($user)
            ->post(route('admin.submissions.cancel-revision', $submission))
            ->assertForbidden();

        $this->assertEquals('revision', $submission->fresh()->status);
    }
}
