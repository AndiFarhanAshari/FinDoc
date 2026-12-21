<?php

namespace Tests\Feature\Admin;

use App\Models\FinancialTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinancialTemplateTest extends TestCase
{
    use RefreshDatabase;

    // ------------------------------------------------------------------ helpers

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function user(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    // ------------------------------------------------------------------ index

    public function test_admin_can_view_financial_templates_index(): void
    {
        FinancialTemplate::factory()->count(3)->create();

        $this->actingAs($this->admin())
            ->get(route('admin.financial-templates.index'))
            ->assertOk()
            ->assertViewIs('admin.financial-templates.index')
            ->assertViewHas('templates');
    }

    public function test_non_admin_cannot_access_financial_templates_index(): void
    {
        $this->actingAs($this->user())
            ->get(route('admin.financial-templates.index'))
            ->assertForbidden();
    }

    // ------------------------------------------------------------------ store

    public function test_admin_can_create_financial_template(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('form-justifikasi.xlsx', 100, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($this->admin())
            ->post(route('admin.financial-templates.store'), [
                'name' => 'Form Justifikasi Anggaran',
                'file_type' => 'excel',
                'file' => $file,
            ])
            ->assertRedirect(route('admin.financial-templates.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('financial_templates', [
            'name' => 'Form Justifikasi Anggaran',
            'file_type' => 'excel',
            'original_filename' => 'form-justifikasi.xlsx',
        ]);

        Storage::disk('public')->assertExists('financial-templates/'.$file->hashName());
    }

    public function test_store_validation_fails_without_required_fields(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.financial-templates.store'), [])
            ->assertSessionHasErrors(['name', 'file_type', 'file']);
    }

    public function test_store_validation_fails_with_invalid_file_type(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.financial-templates.store'), [
                'name' => 'Test',
                'file_type' => 'invalid',
                'file' => UploadedFile::fake()->create('test.pdf', 10),
            ])
            ->assertSessionHasErrors(['file_type']);
    }

    // ------------------------------------------------------------------ update

    public function test_admin_can_update_template_name_and_type(): void
    {
        Storage::fake('public');

        $template = FinancialTemplate::factory()->create([
            'name' => 'Original Name',
            'file_type' => 'word',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.financial-templates.update', $template), [
                'name' => 'Updated Name',
                'file_type' => 'pdf',
            ])
            ->assertRedirect(route('admin.financial-templates.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('financial_templates', [
            'id' => $template->id,
            'name' => 'Updated Name',
            'file_type' => 'pdf',
        ]);
    }

    public function test_admin_can_replace_template_file(): void
    {
        Storage::fake('public');

        $template = FinancialTemplate::factory()->create([
            'file_path' => 'financial-templates/old-file.pdf',
        ]);

        $newFile = UploadedFile::fake()->create('new-file.pdf', 50, 'application/pdf');

        $this->actingAs($this->admin())
            ->post(route('admin.financial-templates.update', $template), [
                'name' => $template->name,
                'file_type' => $template->file_type,
                'file' => $newFile,
            ])
            ->assertRedirect(route('admin.financial-templates.index'));

        $template->refresh();
        $this->assertEquals('new-file.pdf', $template->original_filename);
    }

    // ------------------------------------------------------------------ destroy

    public function test_admin_can_delete_financial_template(): void
    {
        Storage::fake('public');

        $template = FinancialTemplate::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.financial-templates.destroy', $template))
            ->assertRedirect(route('admin.financial-templates.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('financial_templates', ['id' => $template->id]);
    }

    // ------------------------------------------------------------------ download

    public function test_admin_can_download_template(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('template.pdf', 50);
        $stored = $file->store('financial-templates', 'public');
        $template = FinancialTemplate::factory()->create([
            'file_path' => $stored,
            'original_filename' => 'template.pdf',
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.financial-templates.download', $template))
            ->assertOk()
            ->assertHeader('Content-Disposition');
    }
}
