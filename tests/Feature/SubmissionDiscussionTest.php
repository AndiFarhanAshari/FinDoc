<?php

namespace Tests\Feature;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionDiscussionTest extends TestCase
{
    use RefreshDatabase;

    private function createSubmission(User $user): Submission
    {
        return Submission::query()->create([
            'user_id' => $user->id,
            'document_type' => 'Form di Luar Tarif',
            'no_ktn' => 'KTN-DISC-001',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 6000000,
            'period' => 'Agustus 2026',
            'status' => 'in_review',
        ]);
    }

    public function test_user_can_get_messages_for_own_submission(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->createSubmission($user);

        $submission->messages()->create([
            'user_id' => $user->id,
            'sender_type' => 'user',
            'message' => 'Apakah berkas saya sudah lengkap?',
        ]);

        $this->actingAs($user)
            ->getJson(route('user.submissions.messages.index', $submission))
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.message', 'Apakah berkas saya sudah lengkap?');
    }

    public function test_other_user_cannot_access_submission_messages(): void
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        $submission = $this->createSubmission($user1);

        $this->actingAs($user2)
            ->getJson(route('user.submissions.messages.index', $submission))
            ->assertForbidden();
    }

    public function test_user_sending_message_triggers_ai_response(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->createSubmission($user);

        $response = $this->actingAs($user)
            ->postJson(route('user.submissions.messages.store', $submission), [
                'message' => 'Apakah pengajuan ini memerlukan bea materai?',
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user_message.message', 'Apakah pengajuan ini memerlukan bea materai?');

        // AI message should be generated automatically
        $this->assertNotNull($response->json('ai_message'));
        $this->assertEquals('ai', $response->json('ai_message.sender_type'));
        $this->assertStringContainsString('Materai', $response->json('ai_message.message'));

        // Both messages saved to DB
        $this->assertDatabaseCount('submission_messages', 2);
    }

    public function test_user_can_escalate_conversation_to_admin(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->createSubmission($user);

        $this->actingAs($user)
            ->postJson(route('user.submissions.messages.escalate', $submission))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('submission_messages', [
            'submission_id' => $submission->id,
            'is_escalated' => true,
        ]);
    }

    public function test_admin_can_reply_to_submission_discussion(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->createSubmission($user);

        $this->actingAs($admin)
            ->postJson(route('admin.submissions.messages.reply', $submission), [
                'message' => 'Berkas Anda sedang diverifikasi oleh tim Dekanat.',
            ])
            ->assertOk()
            ->assertJsonPath('admin_message.message', 'Berkas Anda sedang diverifikasi oleh tim Dekanat.');

        $this->assertDatabaseHas('submission_messages', [
            'submission_id' => $submission->id,
            'sender_type' => 'admin',
            'message' => 'Berkas Anda sedang diverifikasi oleh tim Dekanat.',
        ]);
    }

    public function test_non_admin_cannot_send_admin_reply(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = $this->createSubmission($user);

        $this->actingAs($user)
            ->postJson(route('admin.submissions.messages.reply', $submission), [
                'message' => 'Mencoba membalas sebagai admin',
            ])
            ->assertForbidden();
    }
}
