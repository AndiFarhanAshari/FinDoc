<?php

namespace App\Http\Controllers\Otorisator;

use App\Events\SubmissionUpdated;
use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\SubmissionSignature;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    /** Daftar pengajuan yang menunggu TTD dari Otorisator yang login */
    public function index(Request $request)
    {
        $user = Auth::user();
        $position = $user->position;

        $submissions = Submission::with(['user', 'stages'])
            ->where('signing_turn', $position)
            ->whereHas('stages', fn ($q) => $q->where('order', 2)->where('status', 'in_progress'))
            ->when($request->search, fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('document_type', 'like', "%{$request->search}%")
                    ->orWhere('no_ktn', 'like', "%{$request->search}%")
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$request->search}%"));
            }))
            ->when($request->date, fn ($q) => $q->whereDate('created_at', $request->date))
            ->when($request->user_id, fn ($q) => $q->where('user_id', $request->user_id))
            ->latest()
            ->paginate(20);

        $users = User::where('role', 'user')->orderBy('name')->get(['id', 'name']);

        return view('otorisator.submissions.index', compact('submissions', 'users'));
    }

    /** Detail dokumen untuk Otorisator */
    public function show(Submission $submission)
    {
        $user = Auth::user();

        // Pastikan pengajuan ini memang giliran user yang login atau sudah pernah ditandatangani
        $isMyTurn = $submission->signing_turn === $user->position
            && $submission->stages->firstWhere('order', 2)?->status === 'in_progress';

        $mySignatureRecord = $submission->submissionSignatures()
            ->where('user_id', $user->id)
            ->where('position', $user->position)
            ->first();

        abort_unless($isMyTurn || $mySignatureRecord, 403, 'Dokumen ini bukan giliran Anda untuk ditandatangani.');

        $submission->load(['stages', 'user', 'submissionSignatures.user', 'agenda']);

        $activeSignature = $user->activeSignature;
        $kaurSignature = $submission->submissionSignatures->firstWhere('position', 'kaur');
        $wadek2Signature = $submission->submissionSignatures->firstWhere('position', 'wadek2');

        return view('otorisator.submissions.show', compact(
            'submission', 'activeSignature', 'isMyTurn', 'mySignatureRecord', 'kaurSignature', 'wadek2Signature'
        ));
    }

    /**
     * Tanda tangani dokumen (buat record draft SubmissionSignature).
     * Ini hanya "membubuhkan TTD" bukan menyelesaikan tahapan.
     */
    public function sign(Request $request, Submission $submission)
    {
        $user = Auth::user();

        abort_unless(
            $submission->signing_turn === $user->position,
            403, 'Bukan giliran Anda untuk menandatangani.'
        );

        abort_unless(
            $submission->stages->firstWhere('order', 2)?->status === 'in_progress',
            422, 'Tahap tanda tangan tidak sedang aktif.'
        );

        abort_unless($user->activeSignature, 422, 'Anda belum memiliki tanda tangan aktif. Silakan upload atau buat tanda tangan terlebih dahulu.');

        $activeSignature = $user->activeSignature;

        // Hapus draft sebelumnya (jika ada) lalu buat yang baru
        $submission->submissionSignatures()
            ->where('user_id', $user->id)
            ->where('status', 'draft')
            ->delete();

        SubmissionSignature::create([
            'submission_id' => $submission->id,
            'user_id' => $user->id,
            'position' => $user->position,
            'signature_id' => $activeSignature->id,
            'signature_image_path' => $activeSignature->image_path,
            'signed_at' => now(),
            'status' => 'draft',
        ]);

        return redirect()->route('otorisator.submissions.show', $submission)
            ->with('success', 'Tanda tangan berhasil dibubuhkan pada dokumen. Klik tombol "Selesai" untuk menyelesaikan proses.');
    }

    /**
     * Batalkan TTD (hapus draft).
     */
    public function unsign(Submission $submission)
    {
        $user = Auth::user();

        $submission->submissionSignatures()
            ->where('user_id', $user->id)
            ->where('status', 'draft')
            ->delete();

        return redirect()->route('otorisator.submissions.show', $submission)
            ->with('success', 'Tanda tangan berhasil dibatalkan.');
    }

    /**
     * Selesaikan tanda tangan (ubah draft ke completed, proses alur).
     */
    public function complete(Submission $submission)
    {
        $user = Auth::user();

        abort_unless(
            $submission->signing_turn === $user->position,
            403, 'Bukan giliran Anda untuk menyelesaikan.'
        );

        $draftRecord = $submission->submissionSignatures()
            ->where('user_id', $user->id)
            ->where('position', $user->position)
            ->where('status', 'draft')
            ->first();

        abort_unless($draftRecord, 422, 'Anda belum menandatangani dokumen ini. Silakan klik "Tanda Tangan Dokumen Ini" terlebih dahulu.');

        // Finalize tanda tangan & hapus cache PDF agar di-regenerate dengan TTD baru
        $draftRecord->update(['status' => 'completed', 'signed_at' => now()]);
        $submission->updateQuietly(['merged_pdf_path' => null]);

        if ($user->position === 'kaur') {
            // Berikutnya giliran Wakil Dekan II
            $submission->update(['signing_turn' => 'wadek2']);

            AuditLogService::log(
                action: 'otorisator_signed',
                description: 'KaUr Keuangan dan SDM FIT telah menandatangani dokumen. Menunggu tanda tangan Wakil Dekan II.',
                submissionId: $submission->id,
                newValues: ['signed_by' => $user->name, 'position' => 'kaur'],
            );

            return redirect()->route('otorisator.submissions.index')
                ->with('success', 'Tanda tangan berhasil diselesaikan! Dokumen telah diteruskan ke Wakil Dekan II.');
        }

        if ($user->position === 'wadek2') {
            // Kedua Otorisator sudah TTD → selesaikan Tahap 2, mulai Tahap 3
            $this->finalizeSigningStage($submission);

            AuditLogService::log(
                action: 'otorisator_signed',
                description: 'Wakil Dekan II telah menandatangani dokumen. Tahap Pengesahan Tanda Tangan selesai.',
                submissionId: $submission->id,
                newValues: ['signed_by' => $user->name, 'position' => 'wadek2'],
            );

            return redirect()->route('otorisator.submissions.index')
                ->with('success', 'Tanda tangan berhasil diselesaikan! Tahap Pengesahan Tanda Tangan telah selesai.');
        }

        return redirect()->route('otorisator.submissions.index')->with('success', 'Proses tanda tangan selesai.');
    }

    /** Finalize: tandai Tahap 2 selesai, aktifkan Tahap 3 */
    private function finalizeSigningStage(Submission $submission): void
    {
        $stage2 = $submission->stages->firstWhere('order', 2);
        if ($stage2) {
            $stage2->update(['status' => 'completed', 'completed_at' => now()]);
        }

        $stage3 = $submission->stages->firstWhere('order', 3);
        if ($stage3) {
            $stage3->update(['status' => 'in_progress', 'started_at' => now()]);
        }

        $submission->update(['signing_turn' => 'completed']);

        broadcast(new SubmissionUpdated($submission));
    }

    /** Otorisator minta revisi (hanya sampai ke Admin dulu) */
    public function requestRevision(Request $request, Submission $submission)
    {
        $user = Auth::user();

        abort_unless(
            $submission->signing_turn === $user->position,
            403, 'Bukan giliran Anda.'
        );

        $request->validate([
            'otorisator_note' => ['required', 'string', 'max:1000'],
        ], ['otorisator_note.required' => 'Catatan revisi wajib diisi.']);

        $submission->update([
            'otorisator_action' => 'revision',
            'otorisator_action_by' => $user->id,
            'otorisator_note' => $request->otorisator_note,
            'otorisator_action_at' => now(),
            'is_forwarded_to_user' => false,
        ]);

        AuditLogService::log(
            action: 'otorisator_revision',
            description: "{$user->positionTitle()} meminta revisi pada dokumen ini. Menunggu tindakan Admin.",
            submissionId: $submission->id,
            newValues: ['note' => $request->otorisator_note, 'by' => $user->name],
        );

        return redirect()->route('otorisator.submissions.index')
            ->with('success', 'Catatan revisi telah dikirim ke Admin.');
    }

    /** Otorisator tolak dokumen (hanya sampai ke Admin dulu) */
    public function reject(Request $request, Submission $submission)
    {
        $user = Auth::user();

        abort_unless(
            $submission->signing_turn === $user->position,
            403, 'Bukan giliran Anda.'
        );

        $request->validate([
            'otorisator_note' => ['required', 'string', 'max:1000'],
        ], ['otorisator_note.required' => 'Alasan penolakan wajib diisi.']);

        $submission->update([
            'otorisator_action' => 'rejected',
            'otorisator_action_by' => $user->id,
            'otorisator_note' => $request->otorisator_note,
            'otorisator_action_at' => now(),
            'is_forwarded_to_user' => false,
        ]);

        AuditLogService::log(
            action: 'otorisator_rejected',
            description: "{$user->positionTitle()} menolak dokumen ini. Menunggu tindakan Admin.",
            submissionId: $submission->id,
            newValues: ['note' => $request->otorisator_note, 'by' => $user->name],
        );

        return redirect()->route('otorisator.submissions.index')
            ->with('success', 'Penolakan dokumen telah dikirim ke Admin.');
    }
}
