<?php

namespace App\Http\Controllers\Admin;

use App\Events\StageUpdated;
use App\Events\SubmissionUpdated;
use App\Http\Controllers\Controller;
use App\Models\Stage;
use App\Models\Submission;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class StageController extends Controller
{
    /** Tambah tahap baru */
    public function store(Request $request, Submission $submission)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $order = $submission->stages()->max('order') + 1;

        $submission->stages()->create([
            'order' => $order,
            'name' => $request->name,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Tahap berhasil ditambahkan.');
    }

    /** Update status, deskripsi, atau minta revisi / tolak tahapan */
    public function update(Request $request, Stage $stage)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,revision,rejected',
            'description' => 'nullable|string|max:1000',
            'revision_note' => 'required_if:status,revision|nullable|string|max:1000',
        ], [
            'revision_note.required_if' => 'Catatan revisi wajib diisi saat meminta revisi.',
        ]);

        $newStatus = $request->status;
        $submission = $stage->submission;

        $updateData = [
            'status' => $newStatus,
            'description' => $request->description,
        ];

        // Atur timestamps berdasarkan status baru
        $updateData['started_at'] = $newStatus === 'in_progress' && ! $stage->started_at ? now() : $stage->started_at;
        $updateData['completed_at'] = $newStatus === 'completed' ? now() : null;

        // Simpan revision_note jika status revision; kosongkan jika bukan
        if ($newStatus === 'revision') {
            $updateData['revision_note'] = $request->revision_note;
            $updateData['revision_file_path'] = null; // reset file lama saat revisi baru
            $updateData['revision_original_filename'] = null;
            $updateData['revision_uploaded_at'] = null;
        } else {
            $updateData['revision_note'] = null;
        }

        $stage->update($updateData);

        // Jika tahapan DITOLAK → hentikan seluruh pengajuan
        if ($newStatus === 'rejected') {
            $submission->update(['status' => 'rejected']);
            broadcast(new SubmissionUpdated($submission));
            broadcast(new StageUpdated($stage));

            return back()->with('success', 'Tahapan ditolak. Pengajuan telah dihentikan.');
        }

        // Jika Tahap 1 (Verifikasi Berkas) SELESAI → aktifkan Tahap 2 dan set signing_turn ke KaUr
        if ($stage->order === 1 && $newStatus === 'completed') {
            $stage2 = $submission->stages()->where('order', 2)->first();
            if ($stage2 && $stage2->status === 'pending') {
                $stage2->update(['status' => 'in_progress', 'started_at' => now()]);
            }

            $submission->update([
                'status' => 'in_review',
                'signing_turn' => 'kaur',
            ]);

            AuditLogService::log(
                action: 'stage_updated',
                description: 'Tahap 1 (Verifikasi Berkas) selesai. Pengajuan diteruskan ke KaUr Keuangan dan SDM FIT untuk tanda tangan.',
                submissionId: $submission->id,
            );

            broadcast(new StageUpdated($stage));
            broadcast(new SubmissionUpdated($submission));

            return back()->with('success', 'Tahap 1 selesai. Dokumen diteruskan ke Otorisator untuk tanda tangan.');
        }

        // Jika Tahap 2 (Pengesahan TTD) — TIDAK BOLEH diselesaikan Admin secara manual
        if ($stage->order === 2 && $newStatus === 'completed') {
            // Batalkan perubahan, kembalikan ke status sebelumnya
            $stage->update(['status' => 'in_progress', 'completed_at' => null]);

            return back()->withErrors(['stage' => 'Tahap Pengesahan Tanda Tangan hanya dapat diselesaikan oleh Otorisator (KaUr dan Wakil Dekan II).']);
        }

        // Jika semua tahapan selesai → submission completed
        $allDone = $submission->stages()->where('status', '!=', 'completed')->doesntExist();
        if ($allDone) {
            $now = now();
            $hours = $submission->created_at->diffInMinutes($now) / 60;
            $submission->update([
                'status' => 'completed',
                'completed_at' => $now,
                'total_processing_hours' => round($hours, 2),
            ]);
        } elseif ($newStatus === 'in_progress') {
            $submission->update(['status' => 'in_review']);
        }

        broadcast(new StageUpdated($stage));

        return back()->with('success', 'Tahap diperbarui.');
    }

    /** Tambah catatan pada tahap */
    public function addNote(Request $request, Stage $stage)
    {
        $request->validate(['content' => 'required|string']);

        $stage->notes()->create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        AuditLogService::log(
            action: 'note_added',
            description: "Catatan ditambahkan pada tahap \"{$stage->name}\": {$request->content}",
            submissionId: $stage->submission_id,
            newValues: ['stage_id' => $stage->id, 'stage_name' => $stage->name],
        );

        broadcast(new StageUpdated($stage));

        return back()->with('success', 'Catatan disimpan.');
    }
}
