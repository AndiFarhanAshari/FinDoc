<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_dashboard_with_calendar_and_agendas(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $submission = Submission::create([
            'user_id' => $user->id,
            'document_type' => 'Kuitansi',
            'period' => '2024',
            'status' => 'in_review',
            'details' => json_encode(['test' => 'test']),
            'files' => json_encode(['test.pdf']),
        ]);

        // Agenda this month
        $agenda1 = Agenda::create([
            'user_id' => $user->id,
            'tanggal' => now()->startOfMonth()->addDays(2)->format('Y-m-d'),
            'waktu' => '09:00',
            'nama_kegiatan' => 'Agenda Bulan Ini',
            'jenis_kegiatan' => 'rapat',
            'lokasi' => 'Gedung A',
            'status' => 'menunggu',
        ]);

        // Upcoming Agenda next month
        $agenda2 = Agenda::create([
            'user_id' => $user->id,
            'tanggal' => now()->addMonths(1)->startOfMonth()->addDays(5)->format('Y-m-d'),
            'waktu' => '10:00',
            'nama_kegiatan' => 'Agenda Terdekat',
            'jenis_kegiatan' => 'rapat',
            'lokasi' => 'Gedung B',
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHasAll([
            'submissions',
            'stats',
            'agendasThisMonth',
            'upcomingAgendas',
            'agendaStats',
        ]);

        $response->assertSee('Kalender Agenda');
        $response->assertSee('Statistik Agenda');
        $response->assertSee('Buat Agenda Terbaru');
        $response->assertSee('Informasi Kegiatan');
        $response->assertSee(route('user.agenda.store'));
        $response->assertSee('Agenda Bulan Ini');
        $response->assertSee('Agenda Terdekat Lainnya');
        $response->assertSee('Agenda Terdekat');
    }

    public function test_user_agenda_create_route_redirects_to_agenda_index_with_modal_param(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('user.agenda.create'));

        $response->assertRedirect(route('user.agenda.index', ['create' => 1]));
    }
}
