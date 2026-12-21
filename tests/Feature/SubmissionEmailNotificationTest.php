<?php

namespace Tests\Feature;

use App\Mail\RevisionRequestedMail;
use App\Mail\SubmissionCompletedMail;
use App\Mail\SubmissionRejectedMail;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SubmissionEmailNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function createInReviewSubmission(User $user): Submission
    {
        $submission = Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'Form di Luar Tarif',
            'no_ktn' => 'KTN-EMAIL-001',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 2500000,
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

    public function test_revision_requested_email_is_queued(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'role' => 'user',
            'email' => 'prodi@unit.com',
        ]);

        $submission = $this->createInReviewSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.request-revision', $submission), [
                'revision_reason' => 'Kuitansi belum bermaterai dan tanda tangan belum lengkap.',
            ])
            ->assertRedirect(route('admin.submissions.show', $submission));

        Mail::assertQueued(RevisionRequestedMail::class, function (RevisionRequestedMail $mail) use ($user, $submission) {
            return $mail->hasTo($user->email) &&
                $mail->submission->id === $submission->id &&
                $mail->submission->revision_reason === 'Kuitansi belum bermaterai dan tanda tangan belum lengkap.';
        });
    }

    public function test_submission_rejected_email_is_queued(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'role' => 'user',
            'email' => 'prodi@unit.com',
        ]);

        $submission = $this->createInReviewSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.reject', $submission), [
                'rejection_reason' => 'Pengajuan melebihi pagu anggaran tahunan.',
            ])
            ->assertRedirect(route('admin.submissions.show', $submission));

        Mail::assertQueued(SubmissionRejectedMail::class, function (SubmissionRejectedMail $mail) use ($user, $submission) {
            return $mail->hasTo($user->email) &&
                $mail->submission->id === $submission->id &&
                $mail->submission->rejection_reason === 'Pengajuan melebihi pagu anggaran tahunan.';
        });
    }

    public function test_submission_completed_email_is_queued(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'role' => 'user',
            'email' => 'prodi@unit.com',
        ]);

        $submission = $this->createInReviewSubmission($user);

        $this->actingAs($admin)
            ->post(route('admin.submissions.shortcut-stage', $submission), [
                'stage_order' => 5,
            ])
            ->assertSessionHas('success');

        Mail::assertQueued(SubmissionCompletedMail::class, function (SubmissionCompletedMail $mail) use ($user, $submission) {
            return $mail->hasTo($user->email) &&
                $mail->submission->id === $submission->id;
        });
    }

    public function test_mailable_renders_view_content(): void
    {
        $user = User::factory()->create([
            'name' => 'D3 Rekayasa Perangkat Lunak',
            'email' => 'rpl@user.com',
        ]);

        $submission = $this->createInReviewSubmission($user);
        $submission->update(['revision_reason' => 'Perbaiki lampiran kuitansi']);

        $mailable = new RevisionRequestedMail($submission);

        $rendered = $mailable->render();

        $this->assertStringContainsString('D3 Rekayasa Perangkat Lunak', $rendered);
        $this->assertStringContainsString('KTN-EMAIL-001', $rendered);
        $this->assertStringContainsString('Perbaiki lampiran kuitansi', $rendered);
        $this->assertStringContainsString('Rp 2.500.000', $rendered);
    }
}
