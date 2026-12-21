<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\CancelAgendaRequest;
use App\Http\Requests\User\CompleteAgendaRequest;
use App\Http\Requests\User\StoreAgendaRequest;
use App\Models\Agenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AgendaController extends Controller
{
    /** Daftar semua agenda milik user yang sedang login. */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'jenis', 'sort']);

        $sort = $filters['sort'] ?? 'newest';

        $agendas = auth()->user()
            ->agendas()
            ->filter($filters)
            ->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('user.agenda.index', compact('agendas'));
    }

    /** Daftar agenda yang sudah selesai untuk upload form pertanggungan. */
    public function completed(Request $request): View
    {
        $filters = $request->only(['search', 'jenis', 'sort']);
        $filters['status'] = 'selesai';

        $sort = $filters['sort'] ?? 'newest';

        $agendas = auth()->user()
            ->agendas()
            ->filter($filters)
            ->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('user.agenda.completed', compact('agendas'));
    }

    /** Redirect ke agenda index dengan query param untuk membuka modal pop-up buat agenda. */
    public function create(): RedirectResponse
    {
        return redirect()->route('user.agenda.index', ['create' => 1]);
    }

    /** Simpan agenda baru dengan status default "menunggu". */
    public function store(StoreAgendaRequest $request): RedirectResponse
    {
        $agenda = auth()->user()->agendas()->create([
            ...$request->validated(),
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('user.agenda.show', $agenda)
            ->with('success', 'Agenda berhasil dibuat dan sedang menunggu persetujuan Otorisator.');
    }

    /** Detail agenda. */
    public function show(Agenda $agenda): View
    {
        abort_if($agenda->user_id !== auth()->id(), 403);

        $agenda->load('submissions');

        return view('user.agenda.show', compact('agenda'));
    }

    /** Selesaikan agenda: simpan hasil dokumentasi & anggaran. */
    public function complete(CompleteAgendaRequest $request, Agenda $agenda): RedirectResponse
    {
        abort_if($agenda->user_id !== auth()->id(), 403);
        abort_if(! $agenda->canBeCompleted(), 403, 'Agenda tidak dapat diselesaikan pada status saat ini.');

        $dokumentasiFiles = [];

        if ($request->hasFile('dokumentasi')) {
            foreach ($request->file('dokumentasi') as $file) {
                $path = $file->store("agendas/{$agenda->id}/dokumentasi", 'private');
                $dokumentasiFiles[] = [
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        $agenda->update([
            'status' => 'selesai',
            'anggaran' => $request->validated()['anggaran'],
            'keterangan_hasil' => $request->validated()['keterangan_hasil'] ?? null,
            'dokumentasi_files' => $dokumentasiFiles ?: null,
            'completed_at' => now(),
        ]);

        return redirect()
            ->route('user.agenda.show', $agenda)
            ->with('success', 'Agenda berhasil diselesaikan. Anda sekarang dapat mengajukan pertanggungan.');
    }

    /** Batalkan agenda yang sudah diterima. */
    public function cancel(CancelAgendaRequest $request, Agenda $agenda): RedirectResponse
    {
        abort_if($agenda->user_id !== auth()->id(), 403);
        abort_if(! $agenda->canBeCancelled(), 403, 'Agenda tidak dapat dibatalkan pada status saat ini.');

        $agenda->update([
            'status' => 'dibatalkan',
            'alasan_pembatalan' => $request->validated()['alasan_pembatalan'] ?? null,
            'cancelled_at' => now(),
        ]);

        return redirect()
            ->route('user.agenda.index')
            ->with('success', 'Agenda berhasil dibatalkan.');
    }

    /** Hapus agenda (hanya status ditolak atau dibatalkan). */
    public function destroy(Agenda $agenda): RedirectResponse
    {
        abort_if($agenda->user_id !== auth()->id(), 403);
        abort_if(! $agenda->canBeDeleted(), 403, 'Agenda hanya dapat dihapus jika berstatus ditolak atau dibatalkan.');

        // Hapus file dokumentasi jika ada
        if ($agenda->dokumentasi_files) {
            foreach ($agenda->dokumentasi_files as $file) {
                if (! empty($file['path'])) {
                    Storage::disk('private')->delete($file['path']);
                }
            }
        }

        $agenda->delete();

        return redirect()
            ->route('user.agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}
