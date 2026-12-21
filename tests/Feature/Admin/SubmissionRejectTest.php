<?php

namespace Tests\Feature\Admin;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionRejectTest extends TestCase
{
    use RefreshDatabase;

    private function pendingSubmission(User $user): Submission
    {
        return Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_reject_with_valid_reason(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->pendingSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.reject', $submission), [
                'rejection_reason' => 'Dokumen tidak memenuhi persyaratan administrasi.',
            ])
            ->assertRedirect(route('admin.submissions.show', $submission));

        $fresh = $submission->fresh();
        $this->assertEquals('rejected', $fresh->status);
        $this->assertEquals('Dokumen tidak memenuhi persyaratan administrasi.', $fresh->rejection_reason);
    }

    public function test_admin_cannot_reject_without_reason(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->pendingSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.reject', $submission))
            ->assertSessionHasErrors('rejection_reason');

        $this->assertEquals('pending', $submission->fresh()->status);
    }

    public function test_admin_can_reject_with_short_reason(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->pendingSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.reject', $submission), [
                'rejection_reason' => 'Salah',
            ])
            ->assertRedirect(route('admin.submissions.show', $submission));

        $fresh = $submission->fresh();
        $this->assertEquals('rejected', $fresh->status);
        $this->assertEquals('Salah', $fresh->rejection_reason);
    }

    public function test_non_admin_cannot_reject_submission(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->pendingSubmission($user);

        $this->actingAs($user)
            ->post(route('admin.submissions.reject', $submission))
            ->assertForbidden();

        $this->assertEquals('pending', $submission->fresh()->status);
    }
}
