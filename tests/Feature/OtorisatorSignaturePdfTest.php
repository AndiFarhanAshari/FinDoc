<?php

namespace Tests\Feature;

use App\Models\Signature;
use App\Models\Stage;
use App\Models\Submission;
use App\Models\SubmissionSignature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtorisatorSignaturePdfTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Buat submission dengan formulir yang sudah diisi dan stage TTD aktif.
     */
    private function makeSigningSubmission(string $signingTurn = 'kaur'): Submission
    {
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::create([
            'user_id' => $user->id,
            'document_type' => 'Test Dokumen',
            'no_ktn' => 'KTN-TEST-001',
            'nominal' => 500000,
            'payment_method' => 'reimbursement',
            'period' => '2026-01',
            'status' => 'in_review',
            'signing_turn' => $signingTurn,
            // Formulir sudah diisi Admin
            'formulir_account_name' => 'Budi Santoso',
            'formulir_account_number' => '1234567890',
            'formulir_bank_name' => 'BNI',
            'formulir_approved_by' => 'KaUr Keuangan dan SDM FIT',
            'formulir_known_by' => 'Wakil Dekan II',
            'formulir_verified_by' => 'Verifikator',
            'formulir_paid_by' => 'Bendahara',
            'formulir_filled_at' => now(),
        ]);

        // Buat stages (1 = Verifikasi selesai, 2 = TTD aktif)
        Stage::create([
            'submission_id' => $submission->id,
            'name' => 'Verifikasi Berkas',
            'order' => 1,
            'status' => 'completed',
        ]);

        Stage::create([
            'submission_id' => $submission->id,
            'name' => 'Pengesahan Tanda Tangan',
            'order' => 2,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        return $submission;
    }

    /**
     * Buat Otorisator dengan tanda tangan aktif.
     */
    private function makeOtorisatorWithSignature(string $position): array
    {
        $otorisator = User::factory()->create([
            'role' => 'otorisator',
            'position' => $position,
        ]);

        $signature = Signature::create([
            'user_id' => $otorisator->id,
            'name' => "TTD {$position}",
            'image_path' => "signatures/{$position}_sig.png",
            'is_active' => true,
        ]);

        return [$otorisator, $signature];
    }

    // =========================================================================
    // Happy path: KaUr menyelesaikan TTD
    // =========================================================================

    public function test_kaur_complete_creates_completed_signature_record(): void
    {
        $submission = $this->makeSigningSubmission('kaur');
        [$kaur, $kaurSig] = $this->makeOtorisatorWithSignature('kaur');

        // KaUr membubuhkan TTD (draft)
        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $kaur->id,
            'position' => 'kaur',
            'signature_id' => $kaurSig->id,
            'signature_image_path' => $kaurSig->image_path,
            'signed_at' => now(),
            'status' => 'draft',
        ]);

        // Selesaikan TTD
        $response = $this->actingAs($kaur)->post(
            route('otorisator.submissions.complete', $submission)
        );

        $response->assertRedirect(route('otorisator.submissions.index'));
        $response->assertSessionHas('success');

        // Record harus berubah jadi completed
        $this->assertDatabaseHas('submission_signatures', [
            'submission_id' => $submission->id,
            'user_id' => $kaur->id,
            'position' => 'kaur',
            'status' => 'completed',
        ]);
    }

    public function test_kaur_complete_invalidates_merged_pdf_cache(): void
    {
        $submission = $this->makeSigningSubmission('kaur');
        [$kaur, $kaurSig] = $this->makeOtorisatorWithSignature('kaur');

        // Simulasikan PDF cache sudah ada
        $submission->updateQuietly(['merged_pdf_path' => 'submissions/merged/1/dokumen.pdf']);

        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $kaur->id,
            'position' => 'kaur',
            'signature_id' => $kaurSig->id,
            'signature_image_path' => $kaurSig->image_path,
            'signed_at' => now(),
            'status' => 'draft',
        ]);

        $this->actingAs($kaur)->post(
            route('otorisator.submissions.complete', $submission)
        );

        // Cache PDF harus dihapus agar regenerasi dengan TTD baru
        $submission->refresh();
        $this->assertNull($submission->merged_pdf_path);
    }

    public function test_kaur_complete_passes_signing_turn_to_wadek2(): void
    {
        $submission = $this->makeSigningSubmission('kaur');
        [$kaur, $kaurSig] = $this->makeOtorisatorWithSignature('kaur');

        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $kaur->id,
            'position' => 'kaur',
            'signature_id' => $kaurSig->id,
            'signature_image_path' => $kaurSig->image_path,
            'signed_at' => now(),
            'status' => 'draft',
        ]);

        $this->actingAs($kaur)->post(
            route('otorisator.submissions.complete', $submission)
        );

        $submission->refresh();
        $this->assertEquals('wadek2', $submission->signing_turn);
    }

    // =========================================================================
    // Happy path: Wadek2 menyelesaikan TTD
    // =========================================================================

    public function test_wadek2_complete_creates_completed_signature_record(): void
    {
        $submission = $this->makeSigningSubmission('wadek2');
        [$wadek2, $wadek2Sig] = $this->makeOtorisatorWithSignature('wadek2');

        // KaUr sudah selesai (completed)
        [$kaur, $kaurSig] = $this->makeOtorisatorWithSignature('kaur');
        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $kaur->id,
            'position' => 'kaur',
            'signature_id' => $kaurSig->id,
            'signature_image_path' => $kaurSig->image_path,
            'signed_at' => now()->subMinutes(10),
            'status' => 'completed',
        ]);

        // Wadek2 membubuhkan draft
        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $wadek2->id,
            'position' => 'wadek2',
            'signature_id' => $wadek2Sig->id,
            'signature_image_path' => $wadek2Sig->image_path,
            'signed_at' => now(),
            'status' => 'draft',
        ]);

        $response = $this->actingAs($wadek2)->post(
            route('otorisator.submissions.complete', $submission)
        );

        $response->assertRedirect(route('otorisator.submissions.index'));

        $this->assertDatabaseHas('submission_signatures', [
            'submission_id' => $submission->id,
            'user_id' => $wadek2->id,
            'position' => 'wadek2',
            'status' => 'completed',
        ]);
    }

    public function test_wadek2_complete_invalidates_merged_pdf_cache(): void
    {
        $submission = $this->makeSigningSubmission('wadek2');
        [$wadek2, $wadek2Sig] = $this->makeOtorisatorWithSignature('wadek2');
        [$kaur, $kaurSig] = $this->makeOtorisatorWithSignature('kaur');

        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $kaur->id,
            'position' => 'kaur',
            'signature_id' => $kaurSig->id,
            'signature_image_path' => $kaurSig->image_path,
            'signed_at' => now()->subMinutes(5),
            'status' => 'completed',
        ]);

        $submission->updateQuietly(['merged_pdf_path' => 'submissions/merged/1/dokumen.pdf']);

        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $wadek2->id,
            'position' => 'wadek2',
            'signature_id' => $wadek2Sig->id,
            'signature_image_path' => $wadek2Sig->image_path,
            'signed_at' => now(),
            'status' => 'draft',
        ]);

        $this->actingAs($wadek2)->post(
            route('otorisator.submissions.complete', $submission)
        );

        $submission->refresh();
        $this->assertNull($submission->merged_pdf_path);
    }

    // =========================================================================
    // Failure paths
    // =========================================================================

    public function test_complete_requires_draft_signature(): void
    {
        $submission = $this->makeSigningSubmission('kaur');
        [$kaur] = $this->makeOtorisatorWithSignature('kaur');

        // Tidak ada draft → harus 422
        $response = $this->actingAs($kaur)->post(
            route('otorisator.submissions.complete', $submission)
        );

        $response->assertStatus(422);
    }

    public function test_kaur_cannot_complete_when_it_is_wadek2_turn(): void
    {
        // Saat giliran Wadek2, KaUr tidak boleh complete
        $submission = $this->makeSigningSubmission('wadek2');
        [$kaur, $kaurSig] = $this->makeOtorisatorWithSignature('kaur');

        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $kaur->id,
            'position' => 'kaur',
            'signature_id' => $kaurSig->id,
            'signature_image_path' => $kaurSig->image_path,
            'signed_at' => now(),
            'status' => 'draft',
        ]);

        $response = $this->actingAs($kaur)->post(
            route('otorisator.submissions.complete', $submission)
        );

        $response->assertStatus(403);
    }

    // =========================================================================
    // Unit: SubmissionSignature positionTitle
    // =========================================================================

    public function test_submission_signature_position_title_kaur(): void
    {
        $record = new SubmissionSignature(['position' => 'kaur']);
        $this->assertEquals('KaUr Keuangan dan SDM FIT', $record->positionTitle());
    }

    public function test_submission_signature_position_title_wadek2(): void
    {
        $record = new SubmissionSignature(['position' => 'wadek2']);
        $this->assertEquals('Wakil Dekan II', $record->positionTitle());
    }
}
