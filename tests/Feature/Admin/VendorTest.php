<?php

namespace Tests\Feature\Admin;

use App\Models\Submission;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VendorTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_vendors_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.vendors.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_vendors_index_with_sidebar_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $vendor = Vendor::factory()->create([
            'name' => 'PT Nusantara Jaya',
            'bank_name' => 'Bank Mandiri',
            'account_number' => '1310012345678',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.vendors.index'))
            ->assertOk();

        $response->assertSee('Vendor');
        $response->assertSee(route('admin.vendors.index'));
        $response->assertSee($vendor->name);
        $response->assertSee($vendor->bank_name);
        $response->assertSee($vendor->account_number);
    }

    public function test_admin_can_search_vendors(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Vendor::factory()->create(['name' => 'CV Catering Mawar', 'bank_name' => 'BCA', 'account_number' => '111222333']);
        Vendor::factory()->create(['name' => 'PT Percetakan Agung', 'bank_name' => 'BNI', 'account_number' => '444555666']);

        $response = $this->actingAs($admin)
            ->get(route('admin.vendors.index', ['search' => 'Catering']))
            ->assertOk();

        $response->assertSee('CV Catering Mawar');
        $response->assertDontSee('PT Percetakan Agung');
    }

    public function test_admin_can_create_vendor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.vendors.store'), [
            'name' => 'PT Sumber Makmur',
            'bank_name' => 'BRI',
            'account_number' => '009988776655',
        ]);

        $response->assertRedirect(route('admin.vendors.index'));
        $this->assertDatabaseHas('vendors', [
            'name' => 'PT Sumber Makmur',
            'bank_name' => 'BRI',
            'account_number' => '009988776655',
        ]);
    }

    public function test_admin_can_update_vendor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $vendor = Vendor::factory()->create([
            'name' => 'Vendor Lama',
            'bank_name' => 'BCA',
            'account_number' => '111111',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.vendors.update', $vendor), [
            'name' => 'Vendor Baru',
            'bank_name' => 'Mandiri',
            'account_number' => '222222',
        ]);

        $response->assertRedirect(route('admin.vendors.index'));
        $this->assertDatabaseHas('vendors', [
            'id' => $vendor->id,
            'name' => 'Vendor Baru',
            'bank_name' => 'Mandiri',
            'account_number' => '222222',
        ]);
    }

    public function test_admin_can_delete_vendor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $vendor = Vendor::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.vendors.destroy', $vendor));

        $response->assertRedirect(route('admin.vendors.index'));
        $this->assertDatabaseMissing('vendors', ['id' => $vendor->id]);
    }

    public function test_admin_submission_show_lists_vendors_and_save_formulir_regenerates_pdf(): void
    {
        Storage::fake('private');

        $admin = User::factory()->create(['role' => 'admin']);
        $pengaju = User::factory()->create(['role' => 'user']);
        $vendor = Vendor::factory()->create([
            'name' => 'PT Vendor Terpercaya',
            'bank_name' => 'Bank Mandiri',
            'account_number' => '1310099887766',
        ]);

        $submission = Submission::create([
            'user_id' => $pengaju->id,
            'submission_type' => 'kuitansi',
            'document_type' => 'Pertanggungan Peralatan',
            'tanggal_ktn' => now()->toDateString(),
            'nominal' => 750000,
            'period' => '2026',
            'payment_method' => 'direct_payment',
            'status' => 'in_review',
        ]);

        $submission->stages()->create([
            'order' => 1,
            'name' => 'Verifikasi Berkas',
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $showResponse = $this->actingAs($admin)
            ->get(route('admin.submissions.show', $submission))
            ->assertOk();

        $showResponse->assertSee('PT Vendor Terpercaya');
        $showResponse->assertSee('Nama Vendor');
        $showResponse->assertSee('Simpan Draf');

        $finishResponse = $this->actingAs($admin)->post(route('admin.submissions.shortcut-stage', $submission), [
            'stage_order' => 1,
            'formulir_account_name' => $vendor->name,
            'formulir_bank_name' => $vendor->bank_name,
            'formulir_account_number' => $vendor->account_number,
            'formulir_approved_by' => 'KaUr Keuangan dan SDM FIT',
            'formulir_known_by' => 'Wakil Dekan II',
            'formulir_verified_by' => 'Staff Verifikasi Keuangan Pusat',
            'formulir_paid_by' => 'Staff Pembayaran Keuangan Pusat',
        ]);

        $finishResponse->assertRedirect();

        $submission->refresh();
        $this->assertEquals('PT Vendor Terpercaya', $submission->formulir_account_name);
        $this->assertEquals('Bank Mandiri', $submission->formulir_bank_name);
        $this->assertEquals('1310099887766', $submission->formulir_account_number);
        $this->assertNotNull($submission->merged_pdf_path);
        Storage::disk('private')->assertExists($submission->merged_pdf_path);

        $coverHtml = view('pdf.submission_cover', ['submission' => $submission->load('user')])->render();
        $this->assertStringContainsString('PT Vendor Terpercaya', $coverHtml);
        $this->assertStringContainsString('BANK MANDIRI', $coverHtml);
        $this->assertStringContainsString('1310099887766', $coverHtml);
    }
}
