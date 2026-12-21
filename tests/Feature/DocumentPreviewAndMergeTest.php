<?php

namespace Tests\Feature;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentPreviewAndMergeTest extends TestCase
{
    use RefreshDatabase;

    private function createDummyPdf(string $filename): UploadedFile
    {
        $validPdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj 2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj 3 0 obj<</Type/Page/MediaBox[0 0 595 842]/Parent 2 0 R/Resources<<>>>>endobj\nxref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000052 00000 n \n0000000101 00000 n \ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n178\n%%EOF";

        return UploadedFile::fake()->createWithContent($filename, $validPdf);
    }

    public function test_user_can_submit_multiple_files_and_generate_merged_pdf(): void
    {
        Storage::fake('private');

        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->post(route('user.documents.store'), [
            'submission_type' => 'kuitansi',
            'document_type' => 'Pertanggungan Uji Coba',
            'no_ktn' => 'KTN-TEST-123',
            'tanggal_ktn' => '2026-08-27',
            'nominal' => 1500000,
            'file_formulir' => $this->createDummyPdf('formulir.pdf'),
            'file_kuitansi' => $this->createDummyPdf('kuitansi.pdf'),
            'file_invoice' => $this->createDummyPdf('invoice.pdf'),
            'files' => [
                $this->createDummyPdf('tambahan1.pdf'),
            ],
        ]);

        $submission = Submission::first();

        $this->assertNotNull($submission);
        $response->assertRedirect(route('user.documents.show', $submission));

        $this->assertCount(4, $submission->attachment_files);
        $this->assertNotNull($submission->merged_pdf_path);
        Storage::disk('private')->assertExists($submission->merged_pdf_path);
    }

    public function test_user_can_preview_merged_pdf_and_attachments_inline(): void
    {
        Storage::fake('private');

        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::create([
            'user_id' => $user->id,
            'document_type' => 'Pertanggungan Konsumsi',
            'no_ktn' => 'KTN-001',
            'tanggal_ktn' => '2026-08-27',
            'nominal' => 250000,
            'period' => '2026',
            'status' => 'in_review',
        ]);

        // Access preview route
        $response = $this->actingAs($user)->get(route('user.submissions.preview-file', [$submission, 'merged']));

        $response->assertOk();
        $this->assertStringContainsString('inline', $response->headers->get('content-disposition', ''));
    }

    public function test_admin_can_preview_user_document(): void
    {
        Storage::fake('private');

        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $submission = Submission::create([
            'user_id' => $user->id,
            'document_type' => 'Sertifikat Tanah & Bangunan',
            'no_ktn' => 'KTN-002',
            'tanggal_ktn' => '2026-08-27',
            'nominal' => 5000000,
            'period' => '2026',
            'status' => 'in_review',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.submissions.preview-file', [$submission, 'merged']));

        $response->assertOk();
        $this->assertStringContainsString('inline', $response->headers->get('content-disposition', ''));
    }

    public function test_unauthorized_user_cannot_preview_other_user_document(): void
    {
        Storage::fake('private');

        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);

        $submission = Submission::create([
            'user_id' => $user1->id,
            'document_type' => 'Honorarium Asisten',
            'no_ktn' => 'KTN-003',
            'tanggal_ktn' => '2026-08-27',
            'nominal' => 750000,
            'period' => '2026',
            'status' => 'in_review',
        ]);

        $response = $this->actingAs($user2)->get(route('user.submissions.preview-file', [$submission, 'merged']));

        $response->assertForbidden();
    }

    public function test_detail_view_renders_preview_card_and_modal(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::create([
            'user_id' => $user->id,
            'document_type' => 'Sertifikat Tanah & Bangunan',
            'no_ktn' => 'KTN-004',
            'tanggal_ktn' => '2026-08-27',
            'nominal' => 4200000,
            'period' => '2026',
            'status' => 'in_review',
        ]);

        $response = $this->actingAs($user)->get(route('user.documents.show', $submission));

        $response->assertOk();
        $response->assertSee('Preview Document');
        $response->assertSee('Tanggal Pengajuan');
        $response->assertSee('Jenis Pertanggungan');
        $response->assertSee('Nominal');
        $response->assertDontSee('Edit Dokumen');

        $submission->update(['status' => 'revision']);
        $this->actingAs($user)->get(route('user.documents.show', $submission))
            ->assertOk()
            ->assertSee('Edit Dokumen');
    }

    public function test_user_can_update_single_file_without_losing_other_files(): void
    {
        Storage::fake('private');

        $user = User::factory()->create(['role' => 'user']);

        $fileFormulir = UploadedFile::fake()->create('formulir_old.pdf', 100, 'application/pdf');
        $fileKuitansi = UploadedFile::fake()->create('kuitansi_old.pdf', 150, 'application/pdf');
        $fileInvoice = UploadedFile::fake()->create('invoice_old.pdf', 200, 'application/pdf');

        $this->actingAs($user)->post(route('user.documents.store'), [
            'submission_type' => 'kuitansi',
            'document_type' => 'Rapat Prodi',
            'no_ktn' => 'KTN-00100',
            'tanggal_ktn' => '2026-08-27',
            'nominal' => 5000000,
            'file_formulir' => $fileFormulir,
            'file_kuitansi' => $fileKuitansi,
            'file_invoice' => $fileInvoice,
        ]);

        $submission = Submission::first();
        $this->assertCount(3, $submission->attachment_files);

        $newKuitansi = UploadedFile::fake()->create('kuitansi_new.pdf', 180, 'application/pdf');

        $response = $this->actingAs($user)->put(route('user.documents.update', $submission), [
            'document_type' => 'Rapat Prodi Updated',
            'no_ktn' => 'KTN-00100',
            'tanggal_ktn' => '2026-08-27',
            'nominal' => 5000000,
            'file_kuitansi' => $newKuitansi,
        ]);

        $response->assertRedirect(route('user.documents.show', $submission));

        $submission->refresh();
        $this->assertCount(3, $submission->attachment_files);

        $names = collect($submission->attachment_files)->pluck('original_name')->toArray();
        $this->assertContains('formulir_old.pdf', $names);
        $this->assertContains('kuitansi_new.pdf', $names);
        $this->assertContains('invoice_old.pdf', $names);
        $this->assertNotContains('kuitansi_old.pdf', $names);
    }
}
