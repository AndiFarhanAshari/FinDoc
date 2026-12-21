<?php

namespace Tests\Feature;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubmissionFileUploadTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test bahwa semua 4 jenis file tersimpan di pengajuan kategori konsumsi.
     * (Kuitansi, Invoice, Daftar Hadir, File Tambahan)
     */
    public function test_all_four_file_types_saved_for_konsumsi_category(): void
    {
        Storage::fake('private');

        $user = User::factory()->create(['role' => 'user']);

        $fileKuitansi = UploadedFile::fake()->create('kuitansi.pdf', 100, 'application/pdf');
        $fileInvoice = UploadedFile::fake()->create('invoice.pdf', 120, 'application/pdf');
        $fileDaftarHadir = UploadedFile::fake()->create('daftar_hadir.pdf', 80, 'application/pdf');
        $fileTambahan = UploadedFile::fake()->create('tambahan.pdf', 90, 'application/pdf');

        $response = $this->actingAs($user)->post(route('user.documents.store'), [
            'submission_type' => 'kuitansi',
            'document_type' => 'Pertanggungan Konsumsi Rapat',
            'tanggal_ktn' => '2026-09-01',
            'nominal' => 500000,
            'payment_method' => 'reimbursement',
            'category' => 'konsumsi',
            'file_kuitansi' => $fileKuitansi,
            'file_invoice' => $fileInvoice,
            'file_daftar_hadir' => $fileDaftarHadir,
            'files' => [$fileTambahan],
        ]);

        $submission = Submission::first();

        $this->assertNotNull($submission);
        $response->assertRedirect(route('user.documents.show', $submission));

        $this->assertCount(4, $submission->attachment_files);

        $types = collect($submission->attachment_files)->pluck('type')->toArray();
        $this->assertContains('kuitansi', $types);
        $this->assertContains('invoice', $types);
        $this->assertContains('daftar_hadir', $types);
        $this->assertContains('additional', $types);

        $names = collect($submission->attachment_files)->pluck('original_name')->toArray();
        $this->assertContains('kuitansi.pdf', $names);
        $this->assertContains('invoice.pdf', $names);
        $this->assertContains('daftar_hadir.pdf', $names);
        $this->assertContains('tambahan.pdf', $names);
    }

    /**
     * Test bahwa semua 3 jenis file tersimpan di pengajuan kategori barang.
     * (Kuitansi, Invoice, Form Kebutuhan Barang/Jasa)
     */
    public function test_three_file_types_saved_for_barang_category(): void
    {
        Storage::fake('private');

        $user = User::factory()->create(['role' => 'user']);

        $fileKuitansi = UploadedFile::fake()->create('kuitansi.pdf', 100, 'application/pdf');
        $fileInvoice = UploadedFile::fake()->create('invoice.pdf', 120, 'application/pdf');
        $fileFormKebutuhan = UploadedFile::fake()->create('form_kebutuhan.pdf', 80, 'application/pdf');

        $response = $this->actingAs($user)->post(route('user.documents.store'), [
            'submission_type' => 'kuitansi',
            'document_type' => 'Pembelian Barang ATK',
            'tanggal_ktn' => '2026-09-01',
            'nominal' => 750000,
            'payment_method' => 'reimbursement',
            'category' => 'barang',
            'file_kuitansi' => $fileKuitansi,
            'file_invoice' => $fileInvoice,
            'file_form_kebutuhan' => $fileFormKebutuhan,
        ]);

        $submission = Submission::first();

        $this->assertNotNull($submission);
        $response->assertRedirect(route('user.documents.show', $submission));

        $this->assertCount(3, $submission->attachment_files);

        $types = collect($submission->attachment_files)->pluck('type')->toArray();
        $this->assertContains('kuitansi', $types);
        $this->assertContains('invoice', $types);
        $this->assertContains('form_kebutuhan', $types);
    }

    /**
     * Test bahwa file tidak duplikat meski ada 2 input dengan name yang sama.
     * Sebelumnya, x-show menyebabkan 2 input file_kuitansi terikut sekaligus.
     */
    public function test_no_duplicate_file_types_when_submitting(): void
    {
        Storage::fake('private');

        $user = User::factory()->create(['role' => 'user']);

        $fileKuitansi = UploadedFile::fake()->create('kuitansi.pdf', 100, 'application/pdf');

        $this->actingAs($user)->post(route('user.documents.store'), [
            'submission_type' => 'kuitansi',
            'document_type' => 'Test Duplikat',
            'tanggal_ktn' => '2026-09-01',
            'nominal' => 100000,
            'category' => 'konsumsi',
            'file_kuitansi' => $fileKuitansi,
        ]);

        $submission = Submission::first();
        $this->assertNotNull($submission);

        $kuitansiFiles = collect($submission->attachment_files)->where('type', 'kuitansi');
        $this->assertCount(1, $kuitansiFiles, 'Hanya boleh ada 1 file kuitansi, tidak boleh duplikat');
    }
}
