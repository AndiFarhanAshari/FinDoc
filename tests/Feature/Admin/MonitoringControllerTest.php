<?php

namespace Tests\Feature\Admin;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonitoringControllerTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function makeSubmission(User $user, string $status): Submission
    {
        return Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'Dokumen Test Monitoring',
            'no_ktn' => 'KTN-TEST-001',
            'period' => 'Juli 2026',
            'status' => $status,
        ]);
    }

    public function test_monitoring_page_requires_auth(): void
    {
        $response = $this->get(route('user.monitoring.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_monitoring_page(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->get(route('user.monitoring.index'));

        $response->assertStatus(200)
            ->assertViewIs('user.monitoring.index');
    }

    public function test_monitoring_shows_in_review_submissions(): void
    {
        $user = $this->makeUser();
        $submission = $this->makeSubmission($user, 'in_review');

        $response = $this->actingAs($user)->get(route('user.monitoring.index'));

        $response->assertStatus(200)
            ->assertViewHas('submissions', fn ($submissions) => $submissions->contains($submission));
    }

    public function test_monitoring_shows_revision_submissions(): void
    {
        $user = $this->makeUser();
        $submission = $this->makeSubmission($user, 'revision');

        $response = $this->actingAs($user)->get(route('user.monitoring.index'));

        $response->assertStatus(200)
            ->assertViewHas('submissions', fn ($submissions) => $submissions->contains($submission));
    }

    public function test_monitoring_shows_rejected_submissions(): void
    {
        $user = $this->makeUser();
        $submission = $this->makeSubmission($user, 'rejected');

        $response = $this->actingAs($user)->get(route('user.monitoring.index'));

        $response->assertStatus(200)
            ->assertViewHas('submissions', fn ($submissions) => $submissions->contains($submission));
    }

    public function test_monitoring_does_not_show_completed_submissions(): void
    {
        $user = $this->makeUser();
        $completed = $this->makeSubmission($user, 'completed');

        $response = $this->actingAs($user)->get(route('user.monitoring.index'));

        $response->assertStatus(200)
            ->assertViewHas('submissions', fn ($submissions) => ! $submissions->contains($completed));
    }

    public function test_monitoring_does_not_show_other_users_submissions(): void
    {
        $user = $this->makeUser();
        $otherUser = $this->makeUser();
        $otherSubmission = $this->makeSubmission($otherUser, 'in_review');

        $response = $this->actingAs($user)->get(route('user.monitoring.index'));

        $response->assertStatus(200)
            ->assertViewHas('submissions', fn ($submissions) => ! $submissions->contains($otherSubmission));
    }

    public function test_admin_cannot_access_monitoring_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('user.monitoring.index'));

        $response->assertStatus(403);
    }
}
