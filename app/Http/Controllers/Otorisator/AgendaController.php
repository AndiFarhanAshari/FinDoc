<?php

namespace App\Http\Controllers\Otorisator;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AgendaController extends Controller
{
    /** Daftar agenda yang menunggu persetujuan otorisator kaprodi_d3si */
    public function index(Request $request): View
    {
        $agendas = Agenda::with('user')
            ->where('status', 'menunggu')
            ->when($request->search, fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('nama_kegiatan', 'like', "%{$request->search}%")
                    ->orWhere('lokasi', 'like', "%{$request->search}%")
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$request->search}%"));
            }))
            ->when($request->jenis, fn ($q) => $q->where('jenis_kegiatan', $request->jenis))
            ->when($request->date, fn ($q) => $q->whereDate('tanggal', $request->date))
            ->when($request->user_id, fn ($q) => $q->where('user_id', $request->user_id))
            ->latest()
            ->paginate(20);

        $users = User::where('role', 'user')->orderBy('name')->get(['id', 'name']);

        $stats = [
            'menunggu' => Agenda::where('status', 'menunggu')->count(),
            'diterima' => Agenda::where('status', 'diterima')->count(),
            'ditolak' => Agenda::where('status', 'ditolak')->whereDate('updated_at', today())->count(),
        ];

        return view('otorisator.agenda.index', compact('agendas', 'users', 'stats'));
    }

    /** Detail agenda yang akan disetujui/ditolak */
    public function show(Agenda $agenda): View
    {
        abort_unless($agenda->isPending(), 403, 'Agenda ini sudah tidak dalam status menunggu persetujuan.');

        $agenda->load('user');

        return view('otorisator.agenda.show', compact('agenda'));
    }

    /** Detail agenda read-only (untuk semua status) */
    public function view(Agenda $agenda): View
    {
        $agenda->load(['user', 'submissions']);

        return view('otorisator.agenda.view', compact('agenda'));
    }

    /** Setujui agenda → status menjadi "diterima" */
    public function approve(Agenda $agenda): RedirectResponse
    {
        abort_unless($agenda->isPending(), 403, 'Agenda ini tidak dapat disetujui.');

        $agenda->update([
            'status' => 'diterima',
            'otorisator_id' => Auth::id(),
            'otorisator_action_at' => now(),
        ]);

        return redirect()->route('otorisator.agenda.index')
            ->with('success', "Agenda \"{$agenda->nama_kegiatan}\" berhasil disetujui.");
    }

    /** Tolak agenda → status menjadi "ditolak" */
    public function reject(Request $request, Agenda $agenda): RedirectResponse
    {
        abort_unless($agenda->isPending(), 403, 'Agenda ini tidak dapat ditolak.');

        $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:1000'],
        ], ['alasan_penolakan.required' => 'Alasan penolakan wajib diisi.']);

        $agenda->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
            'otorisator_id' => Auth::id(),
            'otorisator_action_at' => now(),
        ]);

        return redirect()->route('otorisator.agenda.index')
            ->with('success', "Agenda \"{$agenda->nama_kegiatan}\" telah ditolak.");
    }
}
