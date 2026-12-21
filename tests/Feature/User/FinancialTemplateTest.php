<?php

namespace Tests\Feature\User;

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

    private function user(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    // ------------------------------------------------------------------ index

    public function test_user_can_view_templates_page(): void
    {
        FinancialTemplate::factory()->count(4)->create();

        $this->actingAs($this->user())
            ->get(route('user.templates'))
            ->assertOk()
            ->assertViewIs('user.templates')
            ->assertViewHas('templates');
    }

    public function test_templates_page_shows_template_names(): void
    {
        $template = FinancialTemplate::factory()->create(['name' => 'Form Justifikasi Khusus']);

        $this->actingAs($this->user())
            ->get(route('user.templates'))
            ->assertOk()
            ->assertSee('Form Justifikasi Khusus');
    }

    public function test_templates_page_is_empty_when_no_templates_exist(): void
    {
        $this->actingAs($this->user())
            ->get(route('user.templates'))
            ->assertOk()
            ->assertSee('Belum ada template');
    }

    public function test_unauthenticated_user_is_redirected_from_templates(): void
    {
        $this->get(route('user.templates'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_user_templates_route(): void
    {
        $this->actingAs($this->admin())
            ->get(route('user.templates'))
            ->assertForbidden();
    }

    // ------------------------------------------------------------------ download

    public function test_user_can_download_a_template(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('template.docx', 50);
        $stored = $file->store('financial-templates', 'public');
        $template = FinancialTemplate::factory()->create([
            'file_path' => $stored,
            'original_filename' => 'template.docx',
        ]);

        $this->actingAs($this->user())
            ->get(route('user.templates.download', $template))
            ->assertOk()
            ->assertHeader('Content-Disposition');
    }
}
