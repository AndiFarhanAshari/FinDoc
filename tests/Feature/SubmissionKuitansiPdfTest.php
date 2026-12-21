<?php

namespace Tests\Feature;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubmissionKuitansiPdfTest extends TestCase
{
    use RefreshDatabase;

    private function makeSubmission(User $user, array $overrides = []): Submission
    {
        $submission = new Submission(array_merge([
            'user_id' => $user->id,
            'submission_type' => 'kuitansi',
            'category' => 'konsumsi',
            'document_type' => 'Pertanggungan Rapat Bulanan',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 500000,
            'budget_details' => [
                ['deskripsi' => 'Snack', 'no_ktn' => 'KTN-001', 'harga' => 25000, 'jumlah' => 10],
                ['deskripsi' => 'Air mineral', 'no_ktn' => 'KTN-002', 'harga' => 5000, 'jumlah' => 20],
            ],
        ], $overrides));
        $submission->setRelation('user', $user);

        return $submission;
    }

    /**
     * Test bahwa kuitansi_cover.blade.php dapat di-render tanpa error
     * dan menampilkan kolom KTN untuk kategori konsumsi.
     */
    public function test_kuitansi_cover_view_renders_for_konsumsi(): void
    {
        $user = User::factory()->create(['name' => 'Budi Santoso']);
        $submission = $this->makeSubmission($user);

        $html = view('pdf.kuitansi_cover', ['submission' => $submission])->render();

        $this->assertStringContainsString('Formulir Pertanggungan Kuitansi', $html);
        $this->assertStringContainsString('Pertanggungan Rapat Bulanan', $html);
        $this->assertStringContainsString('Budi Santoso', $html);
        $this->assertStringContainsString('No KTN', $html); // kolom KTN muncul untuk konsumsi
        $this->assertStringContainsString('KTN-001', $html);
        $this->assertStringContainsString('Snack', $html);
        $this->assertStringContainsString('Air mineral', $html);
        $this->assertStringContainsString('Yang Membuat', $html);
    }

    /**
     * Test bahwa kolom KTN tidak muncul untuk kategori barang.
     */
    public function test_kuitansi_cover_hides_ktn_column_for_barang(): void
    {
        $user = User::factory()->create(['name' => 'Siti Rahayu']);
        $submission = $this->makeSubmission($user, [
            'category' => 'barang',
            'document_type' => 'Pertanggungan Pembelian Barang',
            'nominal' => 300000,
            'budget_details' => [
                ['deskripsi' => 'Kertas A4', 'no_ktn' => '', 'harga' => 50000, 'jumlah' => 6],
            ],
        ]);

        $html = view('pdf.kuitansi_cover', ['submission' => $submission])->render();

        $this->assertStringContainsString('Formulir Pertanggungan Kuitansi', $html);
        $this->assertStringContainsString('Kertas A4', $html);
        $this->assertStringNotContainsString('No KTN', $html); // kolom KTN tidak boleh muncul
    }

    /**
     * Test bahwa view kuitansi_cover menampilkan pesan kosong jika tidak ada budget_details.
     */
    public function test_kuitansi_cover_shows_empty_state_without_budget_details(): void
    {
        $user = User::factory()->create();
        $submission = $this->makeSubmission($user, [
            'category' => 'barang',
            'budget_details' => [],
            'nominal' => 0,
        ]);

        $html = view('pdf.kuitansi_cover', ['submission' => $submission])->render();

        $this->assertStringContainsString('Tidak ada detail anggaran', $html);
    }

    /**
     * Test perhitungan subtotal dan total anggaran ditampilkan dengan benar.
     */
    public function test_kuitansi_cover_calculates_totals_correctly(): void
    {
        $user = User::factory()->create();
        $submission = $this->makeSubmission($user, [
            'category' => 'barang',
            'nominal' => 300000,
            'budget_details' => [
                ['deskripsi' => 'Item A', 'no_ktn' => '', 'harga' => 50000, 'jumlah' => 3],
                ['deskripsi' => 'Item B', 'no_ktn' => '', 'harga' => 75000, 'jumlah' => 2],
            ],
        ]);

        $html = view('pdf.kuitansi_cover', ['submission' => $submission])->render();

        // Total: (50000*3) + (75000*2) = 150000 + 150000 = 300000
        $this->assertStringContainsString('300.000', $html); // total
        $this->assertStringContainsString('Total Anggaran', $html);
    }

    public function test_kuitansi_form_displays_applicant_signature_section_only_for_kuitansi(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $kuitansiResponse = $this->actingAs($user)->get(route('user.documents.create.kuitansi'));
        $kuitansiResponse->assertOk();
        $kuitansiResponse->assertSee('Tanda Tangan Pengaju');
        $kuitansiResponse->assertSee('Upload Gambar');
        $kuitansiResponse->assertSee('Tulis Langsung');

        $asprakResponse = $this->actingAs($user)->get(route('user.documents.create.asprak-honor'));
        $asprakResponse->assertOk();
        $asprakResponse->assertDontSee('Tanda Tangan Pengaju');
    }

    public function test_store_kuitansi_saves_uploaded_applicant_signature_and_renders_in_cover(): void
    {
        Storage::fake('private');
        Event::fake();

        $user = User::factory()->create(['role' => 'user', 'name' => 'Andi Wijaya']);
        $sigFile = UploadedFile::fake()->image('ttd-andi.png', 200, 80);

        $response = $this->actingAs($user)->post(route('user.documents.store'), [
            'submission_type' => 'kuitansi',
            'category' => 'barang',
            'document_type' => 'Pertanggungan ATK',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 150000,
            'applicant_signature_type' => 'upload',
            'applicant_signature_image' => $sigFile,
        ]);

        $response->assertRedirect();

        $submission = Submission::latest('id')->first();
        $this->assertNotNull($submission->applicant_signature_path);
        Storage::disk('private')->assertExists($submission->applicant_signature_path);

        $html = view('pdf.kuitansi_cover', ['submission' => $submission->load('user')])->render();
        $this->assertStringContainsString('Yang Membuat,', $html);
        $this->assertStringContainsString('Andi Wijaya', $html);
        if (extension_loaded('gd')) {
            $this->assertStringContainsString('alt="TTD Pengaju"', $html);
        }
    }

    public function test_store_kuitansi_saves_canvas_applicant_signature(): void
    {
        Storage::fake('private');
        Event::fake();

        $user = User::factory()->create(['role' => 'user', 'name' => 'Rina Kusuma']);
        // 1x1 transparent PNG base64
        $base64Png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

        $response = $this->actingAs($user)->post(route('user.documents.store'), [
            'submission_type' => 'kuitansi',
            'category' => 'konsumsi',
            'document_type' => 'Pertanggungan Konsumsi Rapat',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 200000,
            'applicant_signature_type' => 'canvas',
            'applicant_signature_canvas' => $base64Png,
        ]);

        $response->assertRedirect();

        $submission = Submission::latest('id')->first();
        $this->assertNotNull($submission->applicant_signature_path);
        Storage::disk('private')->assertExists($submission->applicant_signature_path);
    }
}
