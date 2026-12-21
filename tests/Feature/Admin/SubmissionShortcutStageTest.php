<?php

namespace Tests\Feature\Admin;

use App\Models\Stage;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionShortcutStageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Buat submission dengan status in_review + 5 tahapan default.
     */
    private function makeInReviewSubmission(User $user): Submission
    {
        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test Shortcut',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'in_review',
        ]);

        foreach (Submission::STAGES as $order => $name) {
            Stage::query()->create([
                'submission_id' => $submission->id,
                'order' => $order,
                'name' => $name,
                'status' => $order === 1 ? 'in_progress' : 'pending',
                'started_at' => $order === 1 ? now() : null,
            ]);
        }

        return $submission;
    }

    public function test_admin_can_shortcut_stages_to_a_middle_stage(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->makeInReviewSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 3])
            ->assertRedirect();

        $stages = $submission->fresh()->stages->keyBy('order');

        // Tahap 1 & 2 harus completed
        $this->assertEquals('completed', $stages->get(1)->status);
        $this->assertEquals('completed', $stages->get(2)->status);
        // Tahap 3 (target) harus completed
        $this->assertEquals('completed', $stages->get(3)->status);
        $this->assertNotNull($stages->get(3)->completed_at);
        // Tahap 4 harus in_progress
        $this->assertEquals('in_progress', $stages->get(4)->status);
        // Tahap 5 harus pending
        $this->assertEquals('pending', $stages->get(5)->status);

        // Submission tetap in_review
        $this->assertEquals('in_review', $submission->fresh()->status);
    }

    public function test_admin_can_shortcut_all_stages_to_complete(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->makeInReviewSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 5])
            ->assertRedirect();

        $stages = $submission->fresh()->stages->keyBy('order');

        // Semua 5 tahap harus completed
        foreach (range(1, 5) as $order) {
            $this->assertEquals('completed', $stages->get($order)->status, "Stage {$order} harus completed");
        }

        // Submission harus menjadi completed
        $this->assertEquals('completed', $submission->fresh()->status);
    }

    public function test_admin_can_shortcut_backward_from_higher_stage(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->makeInReviewSubmission($user);

        // Pertama, maju ke tahap 5
        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 5]);

        // Kemudian, mundur ke tahap 2
        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 2])
            ->assertRedirect();

        $stages = $submission->fresh()->stages->keyBy('order');

        $this->assertEquals('completed', $stages->get(1)->status);
        $this->assertEquals('completed', $stages->get(2)->status);
        $this->assertEquals('in_progress', $stages->get(3)->status);
        $this->assertEquals('pending', $stages->get(4)->status);
        $this->assertEquals('pending', $stages->get(5)->status);
    }

    public function test_shortcut_is_blocked_for_pending_submission(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test Pending',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 3])
            ->assertStatus(422);
    }

    public function test_shortcut_is_blocked_for_rejected_submission(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'SPJ Test Rejected',
            'period' => 'Juni 2026',
            'original_file_path' => 'submissions/test.pdf',
            'status' => 'rejected',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 2])
            ->assertStatus(422);
    }

    public function test_non_admin_cannot_use_shortcut(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->makeInReviewSubmission($user);

        $this->actingAs($user)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 2])
            ->assertForbidden();
    }

    public function test_shortcut_requires_valid_stage_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->makeInReviewSubmission($user);

        // stage_order 0 tidak valid
        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 0])
            ->assertSessionHasErrors('stage_order');

        // stage_order 6 tidak valid (max adalah 5)
        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), ['stage_order' => 6])
            ->assertSessionHasErrors('stage_order');
    }
}
