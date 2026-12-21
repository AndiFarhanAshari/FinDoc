<?php

namespace Tests\Feature\User;

use App\Models\Agenda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function agendaData(): array
    {
        return [
            'nama_kegiatan' => 'Rapat Koordinasi Bulanan',
            'jenis_kegiatan' => 'rapat',
            'tanggal' => now()->addDays(7)->format('Y-m-d'),
            'waktu' => '09:00 - 11:00 WIB',
            'lokasi' => 'Ruang Rapat Gedung A',
        ];
    }

    public function test_user_can_view_agenda_list(): void
    {
        $user = $this->user();
        Agenda::factory()->count(3)->for($user)->create();

        $this->actingAs($user)
            ->get(route('user.agenda.index'))
            ->assertOk()
            ->assertViewIs('user.agenda.index')
            ->assertViewHas('agendas');
    }

    public function test_user_can_create_new_agenda_with_default_pending_status(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->post(route('user.agenda.store'), $this->agendaData())
            ->assertRedirect();

        $agenda = Agenda::first();
        $this->assertNotNull($agenda);
        $this->assertEquals('menunggu', $agenda->status);
        $this->assertEquals($user->id, $agenda->user_id);
        $this->assertEquals('Rapat Koordinasi Bulanan', $agenda->nama_kegiatan);
    }

    public function test_user_can_create_agenda_with_jenis_kegiatan_lainnya(): void
    {
        $user = $this->user();
        $data = array_merge($this->agendaData(), ['jenis_kegiatan' => 'lainnya']);

        $this->actingAs($user)
            ->post(route('user.agenda.store'), $data)
            ->assertRedirect();

        $agenda = Agenda::where('jenis_kegiatan', 'lainnya')->first();
        $this->assertNotNull($agenda);
        $this->assertEquals('lainnya', $agenda->jenis_kegiatan);
        $this->assertEquals('Lainnya', $agenda->jenisKegiatanLabel());
    }

    public function test_store_agenda_requires_nama_kegiatan(): void
    {
        $user = $this->user();
        $data = $this->agendaData();
        unset($data['nama_kegiatan']);

        $this->actingAs($user)
            ->post(route('user.agenda.store'), $data)
            ->assertSessionHasErrors('nama_kegiatan');
    }

    public function test_store_agenda_requires_valid_jenis_kegiatan(): void
    {
        $user = $this->user();
        $data = array_merge($this->agendaData(), ['jenis_kegiatan' => 'invalid_type']);

        $this->actingAs($user)
            ->post(route('user.agenda.store'), $data)
            ->assertSessionHasErrors('jenis_kegiatan');
    }

    public function test_user_can_view_their_own_agenda(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->create();

        $this->actingAs($user)
            ->get(route('user.agenda.show', $agenda))
            ->assertOk()
            ->assertViewIs('user.agenda.show');
    }

    public function test_user_cannot_view_other_users_agenda(): void
    {
        $user = $this->user();
        $otherUser = $this->user();
        $agenda = Agenda::factory()->for($otherUser)->create();

        $this->actingAs($user)
            ->get(route('user.agenda.show', $agenda))
            ->assertForbidden();
    }

    public function test_user_can_cancel_agenda_when_status_is_accepted(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->accepted()->create();

        $this->actingAs($user)
            ->post(route('user.agenda.cancel', $agenda), [
                'alasan_pembatalan' => 'Rencana berubah.',
            ])
            ->assertRedirect(route('user.agenda.index'));

        $this->assertEquals('dibatalkan', $agenda->fresh()->status);
        $this->assertNotNull($agenda->fresh()->cancelled_at);
    }

    public function test_user_cannot_cancel_agenda_when_status_is_not_accepted(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->pending()->create();

        $this->actingAs($user)
            ->post(route('user.agenda.cancel', $agenda))
            ->assertForbidden();
    }

    public function test_user_can_complete_agenda_with_budget(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->accepted()->create();

        $this->actingAs($user)
            ->post(route('user.agenda.complete', $agenda), [
                'anggaran' => 750000,
                'keterangan_hasil' => 'Kegiatan berjalan lancar.',
            ])
            ->assertRedirect(route('user.agenda.show', $agenda));

        $fresh = $agenda->fresh();
        $this->assertEquals('selesai', $fresh->status);
        $this->assertEquals(750000, $fresh->anggaran);
        $this->assertNotNull($fresh->completed_at);
    }

    public function test_user_cannot_complete_agenda_without_anggaran(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->accepted()->create();

        $this->actingAs($user)
            ->post(route('user.agenda.complete', $agenda), [])
            ->assertSessionHasErrors('anggaran');
    }

    public function test_user_cannot_complete_agenda_when_status_is_not_accepted(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->pending()->create();

        $this->actingAs($user)
            ->post(route('user.agenda.complete', $agenda), ['anggaran' => 100000])
            ->assertForbidden();
    }

    public function test_user_can_delete_agenda_if_rejected(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->rejected()->create();

        $this->actingAs($user)
            ->delete(route('user.agenda.destroy', $agenda))
            ->assertRedirect(route('user.agenda.index'));

        $this->assertModelMissing($agenda);
    }

    public function test_user_can_delete_agenda_if_cancelled(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->cancelled()->create();

        $this->actingAs($user)
            ->delete(route('user.agenda.destroy', $agenda))
            ->assertRedirect(route('user.agenda.index'));

        $this->assertModelMissing($agenda);
    }

    public function test_user_cannot_delete_agenda_if_pending(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->pending()->create();

        $this->actingAs($user)
            ->delete(route('user.agenda.destroy', $agenda))
            ->assertForbidden();

        $this->assertModelExists($agenda);
    }

    public function test_user_cannot_delete_agenda_if_accepted(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->accepted()->create();

        $this->actingAs($user)
            ->delete(route('user.agenda.destroy', $agenda))
            ->assertForbidden();

        $this->assertModelExists($agenda);
    }

    public function test_user_cannot_delete_agenda_if_completed(): void
    {
        $user = $this->user();
        $agenda = Agenda::factory()->for($user)->completed()->create();

        $this->actingAs($user)
            ->delete(route('user.agenda.destroy', $agenda))
            ->assertForbidden();

        $this->assertModelExists($agenda);
    }

    public function test_user_cannot_delete_other_users_agenda(): void
    {
        $user = $this->user();
        $otherUser = $this->user();
        $agenda = Agenda::factory()->for($otherUser)->rejected()->create();

        $this->actingAs($user)
            ->delete(route('user.agenda.destroy', $agenda))
            ->assertForbidden();

        $this->assertModelExists($agenda);
    }

    public function test_agenda_index_filters_by_status(): void
    {
        $user = $this->user();
        Agenda::factory()->for($user)->pending()->create();
        Agenda::factory()->for($user)->completed()->create();

        $response = $this->actingAs($user)
            ->get(route('user.agenda.index', ['status' => 'menunggu']))
            ->assertOk();

        $agendas = $response->viewData('agendas');
        $this->assertEquals(1, $agendas->total());
    }

    public function test_agenda_index_does_not_show_other_users_agendas(): void
    {
        $user = $this->user();
        $otherUser = $this->user();
        Agenda::factory()->for($otherUser)->count(5)->create();

        $response = $this->actingAs($user)
            ->get(route('user.agenda.index'))
            ->assertOk();

        $agendas = $response->viewData('agendas');
        $this->assertEquals(0, $agendas->total());
    }

    public function test_completed_agenda_page_shows_only_completed_agendas(): void
    {
        $user = $this->user();
        $otherUser = $this->user();

        $pending = Agenda::factory()->for($user)->pending()->create(['nama_kegiatan' => 'Agenda Menunggu']);
        $accepted = Agenda::factory()->for($user)->accepted()->create(['nama_kegiatan' => 'Agenda Diterima']);
        $completed = Agenda::factory()->for($user)->completed()->create(['nama_kegiatan' => 'Agenda Selesai Valid']);
        $otherCompleted = Agenda::factory()->for($otherUser)->completed()->create(['nama_kegiatan' => 'Agenda Orang Lain']);

        $response = $this->actingAs($user)
            ->get(route('user.agenda.completed'))
            ->assertOk();

        $agendas = $response->viewData('agendas');
        $this->assertEquals(1, $agendas->total());
        $this->assertEquals($completed->id, $agendas->first()->id);

        $response->assertSee('Agenda Selesai Valid');
        $response->assertDontSee('Agenda Menunggu');
        $response->assertDontSee('Agenda Diterima');
        $response->assertDontSee('Agenda Orang Lain');
        $response->assertSee('Lihat Semua Kegiatan');
        $response->assertSee(route('user.agenda.index'));
        $response->assertSee(route('user.agenda.completed'));
    }

    public function test_completed_agenda_page_filters_by_search_and_jenis(): void
    {
        $user = $this->user();

        Agenda::factory()->for($user)->completed()->create([
            'nama_kegiatan' => 'Rapat Koordinasi Tahunan',
            'jenis_kegiatan' => 'rapat',
        ]);
        Agenda::factory()->for($user)->completed()->create([
            'nama_kegiatan' => 'Workshop Keamanan Siber',
            'jenis_kegiatan' => 'workshop_seminar',
        ]);

        $response = $this->actingAs($user)
            ->get(route('user.agenda.completed', ['search' => 'Workshop', 'jenis' => 'workshop_seminar']))
            ->assertOk();

        $agendas = $response->viewData('agendas');
        $this->assertEquals(1, $agendas->total());
        $this->assertEquals('Workshop Keamanan Siber', $agendas->first()->nama_kegiatan);
    }
}
