<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Stage;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaDetailAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    private function createKaur(): User
    {
        return User::factory()->create([
            'role' => 'otorisator',
            'position' => 'kaur',
        ]);
    }

    private function createWadek2(): User
    {
        return User::factory()->create([
            'role' => 'otorisator',
            'position' => 'wadek2',
        ]);
    }

    public function test_admin_can_view_agenda_detail(): void
    {
        $admin = $this->createAdmin();
        $agenda = Agenda::factory()->create([
            'nama_kegiatan' => 'Workshop Kurikulum Baru',
            'status' => 'selesai',
            'anggaran' => 1500000,
            'keterangan_hasil' => 'Kegiatan berjalan lancar dan menghasilkan dokumen kurikulum baru.',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.agenda.show', $agenda));

        $response->assertOk()
            ->assertViewIs('admin.agenda.show')
            ->assertSee('Workshop Kurikulum Baru')
            ->assertSee('Hasil Pelaksanaan')
            ->assertSee('1.500.000');
    }

    public function test_kaur_can_view_agenda_detail_via_otorisator_agenda_view(): void
    {
        $kaur = $this->createKaur();
        $agenda = Agenda::factory()->create([
            'nama_kegiatan' => 'Rapat Koordinasi Anggaran',
            'status' => 'selesai',
            'anggaran' => 750000,
            'keterangan_hasil' => 'Rapat selesai sesuai jadwal.',
        ]);

        $response = $this->actingAs($kaur)
            ->get(route('otorisator.agenda.view', $agenda));

        $response->assertOk()
            ->assertViewIs('otorisator.agenda.view')
            ->assertSee('Rapat Koordinasi Anggaran')
            ->assertSee('Hasil Pelaksanaan')
            ->assertSee('750.000');
    }

    public function test_wadek2_can_view_agenda_detail_via_otorisator_agenda_view(): void
    {
        $wadek2 = $this->createWadek2();
        $agenda = Agenda::factory()->create([
            'nama_kegiatan' => 'Seminar Nasional Riset',
            'status' => 'diterima',
        ]);

        $response = $this->actingAs($wadek2)
            ->get(route('otorisator.agenda.view', $agenda));

        $response->assertOk()
            ->assertViewIs('otorisator.agenda.view')
            ->assertSee('Seminar Nasional Riset');
    }

    public function test_otorisator_submission_detail_displays_informasi_agenda(): void
    {
        $kaur = $this->createKaur();
        $user = User::factory()->create(['role' => 'user']);

        $agenda = Agenda::factory()->create([
            'user_id' => $user->id,
            'nama_kegiatan' => 'Kegiatan Terkait Submission',
            'status' => 'selesai',
        ]);

        $submission = Submission::create([
            'user_id' => $user->id,
            'agenda_id' => $agenda->id,
            'document_type' => 'Kuitansi',
            'nominal' => 500000,
            'period' => '2026-09',
            'signing_turn' => 'kaur',
            'status' => 'in_review',
        ]);

        Stage::create([
            'submission_id' => $submission->id,
            'name' => 'Tahap Pengesahan',
            'order' => 2,
            'status' => 'in_progress',
        ]);

        $response = $this->actingAs($kaur)
            ->get(route('otorisator.submissions.show', $submission));

        $response->assertOk()
            ->assertSee('Informasi Agenda')
            ->assertSee('Kegiatan Terkait Submission')
            ->assertSee(route('otorisator.agenda.view', $agenda));
    }

    public function test_admin_submission_detail_displays_informasi_agenda_with_admin_link(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create(['role' => 'user']);

        $agenda = Agenda::factory()->create([
            'user_id' => $user->id,
            'nama_kegiatan' => 'Kegiatan Admin Check',
            'status' => 'selesai',
        ]);

        $submission = Submission::create([
            'user_id' => $user->id,
            'agenda_id' => $agenda->id,
            'document_type' => 'Kuitansi',
            'nominal' => 250000,
            'period' => '2026-09',
            'status' => 'in_review',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.submissions.show', $submission));

        $response->assertOk()
            ->assertSee('Informasi Agenda')
            ->assertSee('Kegiatan Admin Check')
            ->assertSee(route('admin.agenda.show', $agenda));
    }
}
