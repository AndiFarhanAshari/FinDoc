<?php

namespace App\Http\Controllers\Admin;

use App\Events\SubmissionUpdated;
use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\User;
use App\Models\Vendor;
use App\Services\SubmissionPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('role', 'user')->orderBy('name')->get(['id', 'name']);

        $submissions = Submission::with(['user', 'stages'])
            ->when($request->date, fn ($q) => $q->whereDate('created_at', $request->date))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->user_id, fn ($q) => $q->where('user_id', $request->user_id))
            ->when($request->search, fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('document_type', 'like', "%{$request->search}%")
                    ->orWhere('no_ktn', 'like', "%{$request->search}%")
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$request->search}%"));
            }))
            ->latest()
            ->paginate(20);

        return view('admin.submissions.index', compact('submissions', 'users'));
    }

    public function show(Submission $submission)
    {
        $submission->load('stages', 'user', 'auditLogs.user', 'agenda');
        $vendors = Vendor::orderBy('name')->get(['id', 'name', 'bank_name', 'account_number']);

        return view('admin.submissions.show', compact('submission', 'vendors'));
    }

    /** Terima pengajuan dan buat 5 tahapan otomatis */
    public function accept(Submission $submission)
    {
        abort_unless($submission->status === 'pending', 422, 'Hanya pengajuan pending yang dapat diterima.');

        $submission->update([
            'status' => 'in_review',
            'signing_turn' => null, // akan diisi saat Tahap 1 selesai
        ]);

        foreach (Submission::STAGES as $order => $name) {
            $submission->stages()->create([
                'order' => $order,
                'name' => $name,
                'status' => $order === 1 ? 'in_progress' : 'pending',
                'started_at' => $order === 1 ? now() : null,
            ]);
        }

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Pengajuan telah diterima dan tahapan dibuat.');
    }

    /**
     * Admin meneruskan tindakan Otorisator (revisi/tolak) ke Pengaju.
     */
    public function forwardOtorisatorAction(Submission $submission)
    {
        abort_unless(! empty($submission->otorisator_action), 422, 'Tidak ada tindakan otorisator yang perlu diteruskan.');

        if ($submission->otorisator_action === 'revision') {
            $submission->update([
                'status' => 'revision',
                'revision_reason' => "[Dari Otorisator] {$submission->otorisator_note}",
                'is_forwarded_to_user' => true,
            ]);
        } elseif ($submission->otorisator_action === 'rejected') {
            $submission->update([
                'status' => 'rejected',
                'rejection_reason' => "[Dari Otorisator] {$submission->otorisator_note}",
                'is_forwarded_to_user' => true,
            ]);
        }

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Tindakan otorisator berhasil diteruskan ke pengaju.');
    }

    /**
     * Admin membatalkan tindakan Otorisator (reset kembali ke antrean otorisator).
     */
    public function cancelOtorisatorAction(Submission $submission)
    {
        abort_unless(! empty($submission->otorisator_action), 422, 'Tidak ada tindakan otorisator yang perlu dibatalkan.');

        // Reset submission ke kondisi menunggu otorisator lagi
        $previousTurn = $submission->otorisatorActionBy?->position ?? 'kaur';

        // Jika sudah diteruskan ke user, batalkan status user juga
        if ($submission->is_forwarded_to_user) {
            $submission->update([
                'status' => 'in_review',
                'revision_reason' => null,
                'rejection_reason' => null,
            ]);
        }

        $submission->update([
            'otorisator_action' => null,
            'otorisator_action_by' => null,
            'otorisator_note' => null,
            'otorisator_action_at' => null,
            'is_forwarded_to_user' => false,
            'signing_turn' => $previousTurn, // kembalikan ke giliran otorisator tersebut
        ]);

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Tindakan otorisator berhasil dibatalkan. Pengajuan kembali ke antrean otorisator.');
    }

    /** Tolak pengajuan dokumen */
    public function reject(Request $request, Submission $submission)
    {
        abort_unless(in_array($submission->status, ['pending', 'in_review', 'revision']), 422, 'Pengajuan tidak dapat ditolak.');

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $submission->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'revision_reason' => null,
        ]);

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Pengajuan telah ditolak.');
    }

    /** Batalkan penolakan dan kembalikan ke status sebelumnya */
    public function cancelRejection(Submission $submission)
    {
        abort_unless($submission->status === 'rejected', 422, 'Hanya pengajuan yang ditolak yang dapat dibatalkan.');

        $hasStages = $submission->stages()->exists();

        if ($hasStages) {
            // Sudah memiliki tahapan → kembalikan ke in_review agar bisa lanjut proses
            // Jika ada stage yang ter-reject, kembalikan ke in_progress
            $rejectedStage = $submission->stages()->where('status', 'rejected')->first();
            if ($rejectedStage) {
                $rejectedStage->update([
                    'status' => 'in_progress',
                    'completed_at' => null,
                ]);
            }

            $submission->update([
                'status' => 'in_review',
                'rejection_reason' => null,
            ]);
        } else {
            // Belum memiliki tahapan (ditolak saat masih pending) → kembalikan ke pending
            $submission->update([
                'status' => 'pending',
                'rejection_reason' => null,
            ]);
        }

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Penolakan telah dibatalkan.');
    }

    /** Minta revisi dari user */
    public function requestRevision(Request $request, Submission $submission)
    {
        abort_unless(in_array($submission->status, ['in_review', 'revision']), 422, 'Pengajuan tidak dapat diminta revisi.');

        $request->validate([
            'revision_reason' => ['required', 'string', 'max:1000'],
        ], [
            'revision_reason.required' => 'Alasan revisi wajib diisi.',
        ]);

        $submission->update([
            'status' => 'revision',
            'revision_reason' => $request->revision_reason,
        ]);

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Permintaan revisi telah dikirim ke user.');
    }

    /** Batalkan revisi dan kembalikan submission ke in_review */
    public function cancelRevision(Submission $submission)
    {
        abort_unless($submission->status === 'revision', 422, 'Hanya pengajuan yang menunggu revisi yang dapat dibatalkan.');

        $submission->update([
            'status' => 'in_review',
            'revision_reason' => null,
        ]);

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Permintaan revisi telah dibatalkan. Pengajuan kembali diproses.');
    }

    /** Batch shortcut: tandai tahapan untuk banyak submission sekaligus dari berbagai tahapan */
    public function batchStage(Request $request)
    {
        $request->validate([
            'selections' => 'required|array',
            'selections.*' => 'array',
            'selections.*.*' => 'integer|exists:submissions,id',
        ]);

        $count = 0;

        foreach ($request->selections as $targetOrder => $submissionIds) {
            if (empty($submissionIds)) {
                continue;
            }

            $targetOrder = (int) $targetOrder;
            $submissions = Submission::with('stages')
                ->whereIn('id', $submissionIds)
                ->whereIn('status', ['in_review', 'completed'])
                ->get();

            foreach ($submissions as $submission) {
                $stages = $submission->stages->keyBy('order');

                foreach (Submission::STAGES as $order => $name) {
                    $stage = $stages->get($order);

                    if (! $stage) {
                        continue;
                    }

                    if ($order <= $targetOrder) {
                        $stage->update([
                            'status' => 'completed',
                            'started_at' => $stage->started_at ?? now(),
                            'completed_at' => $stage->completed_at ?? now(),
                        ]);
                    } elseif ($order === $targetOrder + 1) {
                        $stage->update([
                            'status' => 'in_progress',
                            'started_at' => $stage->started_at ?? now(),
                            'completed_at' => null,
                        ]);
                    } else {
                        $stage->update([
                            'status' => 'pending',
                            'started_at' => null,
                            'completed_at' => null,
                        ]);
                    }
                }

                $newStatus = $targetOrder >= 5 ? 'completed' : 'in_review';
                if ($newStatus === 'completed') {
                    $now = now();
                    $hours = $submission->created_at->diffInMinutes($now) / 60;
                    $submission->update([
                        'status' => $newStatus,
                        'completed_at' => $now,
                        'total_processing_hours' => round($hours, 2),
                    ]);
                } else {
                    $submission->update(['status' => $newStatus]);
                }

                // Set signing_turn agar submission muncul di antrean Otorisator yang tepat
                if ($targetOrder === 1) {
                    $submission->update(['signing_turn' => 'kaur']);
                } elseif ($targetOrder >= 2) {
                    $submission->update(['signing_turn' => 'completed']);
                }

                broadcast(new SubmissionUpdated($submission));
            }
            $count += count($submissionIds);
        }

        return back()->with('success', "Berhasil memperbarui tahapan untuk {$count} pengajuan yang dipilih.");
    }

    /** Shortcut: tandai semua tahapan s/d order tertentu sebagai selesai (max 5 tahapan) */
    public function shortcutStage(Request $request, Submission $submission)
    {
        $request->validate([
            'stage_order' => 'required|integer|min:1|max:5',
        ]);

        // Hanya bisa dijalankan jika submission sedang diproses
        abort_unless(
            in_array($submission->status, ['in_review', 'completed']),
            422,
            'Dokumen harus dalam status diproses untuk menggunakan fitur ini.'
        );

        $targetOrder = (int) $request->stage_order;
        $stages = $submission->stages()->orderBy('order')->get()->keyBy('order');

        foreach (Submission::STAGES as $order => $name) {
            $stage = $stages->get($order);

            if (! $stage) {
                continue;
            }

            if ($order <= $targetOrder) {
                // Tahapan hingga target → completed
                $stage->update([
                    'status' => 'completed',
                    'started_at' => $stage->started_at ?? now(),
                    'completed_at' => now(),
                ]);
            } elseif ($order === $targetOrder + 1) {
                // Tahapan pertama setelah target → in_progress (jika belum completed semua)
                $stage->update([
                    'status' => 'in_progress',
                    'started_at' => now(),
                    'completed_at' => null,
                ]);
            } else {
                // Tahapan sesudahnya → kembali ke pending
                $stage->update([
                    'status' => 'pending',
                    'started_at' => null,
                    'completed_at' => null,
                ]);
            }
        }

        // Update status submission
        $newStatus = $targetOrder >= 5 ? 'completed' : 'in_review';
        if ($newStatus === 'completed') {
            $now = now();
            $hours = $submission->created_at->diffInMinutes($now) / 60;
            $submission->update([
                'status' => $newStatus,
                'completed_at' => $now,
                'total_processing_hours' => round($hours, 2),
            ]);
        } else {
            $submission->update(['status' => $newStatus]);
        }

        // Set signing_turn agar submission muncul di antrean Otorisator yang tepat
        if ($targetOrder === 1) {
            // Stage 1 selesai, stage 2 in_progress → giliran KaUr
            $submission->update(['signing_turn' => 'kaur']);
        } elseif ($targetOrder >= 2) {
            // Stage 2 atau lebih sudah dilewati → signing selesai
            $submission->update(['signing_turn' => 'completed']);
        }

        broadcast(new SubmissionUpdated($submission));

        // Ketika tahap Verifikasi Berkas (order=1) selesai, simpan formulir (jika dikirim) lalu perbarui PDF cover
        if ($targetOrder === 1) {
            if ($request->has('formulir_approved_by')) {
                $isDirectPayment = ($submission->payment_method ?? 'reimbursement') === 'direct_payment';

                $formulirRules = [
                    'formulir_approved_by' => ['required', 'string', 'max:255'],
                    'formulir_known_by' => ['required', 'string', 'max:255'],
                    'formulir_verified_by' => ['required', 'string', 'max:255'],
                    'formulir_paid_by' => ['required', 'string', 'max:255'],
                ];

                if ($isDirectPayment) {
                    $formulirRules['formulir_account_name'] = ['required', 'string', 'max:255'];
                    $formulirRules['formulir_account_number'] = ['required', 'string', 'max:50'];
                    $formulirRules['formulir_bank_name'] = ['required', 'string', 'max:100'];
                }

                $formulirData = $request->validate($formulirRules);

                if (! $isDirectPayment) {
                    $formulirData['formulir_account_name'] = $submission->user->name ?? null;
                    $formulirData['formulir_account_number'] = $submission->account_number;
                    $formulirData['formulir_bank_name'] = $submission->bank_name;
                }

                $formulirData['formulir_filled_at'] = now();
                $submission->update($formulirData);
            }

            try {
                SubmissionPdfService::buildMergedPdf($submission->fresh());
            } catch (\Throwable) {
                // PDF regeneration gagal tidak menghentikan proses
            }
        }

        return back()->with('success', 'Tahapan berhasil diperbarui hingga "'.Submission::STAGES[$targetOrder].'".');
    }

    /** Simpan data Formulir Pertanggungan Beban yang diisi Admin */
    public function saveFormulir(Request $request, Submission $submission): RedirectResponse
    {
        abort_unless($submission->status === 'in_review', 422, 'Formulir hanya dapat diisi saat pengajuan sedang diverifikasi.');

        $isDirectPayment = ($submission->payment_method ?? 'reimbursement') === 'direct_payment';

        $rules = [
            'formulir_approved_by' => ['required', 'string', 'max:255'],
            'formulir_known_by' => ['required', 'string', 'max:255'],
            'formulir_verified_by' => ['required', 'string', 'max:255'],
            'formulir_paid_by' => ['required', 'string', 'max:255'],
        ];

        // Data pembayaran hanya wajib diisi untuk Direct Payment
        if ($isDirectPayment) {
            $rules['formulir_account_name'] = ['required', 'string', 'max:255'];
            $rules['formulir_account_number'] = ['required', 'string', 'max:50'];
            $rules['formulir_bank_name'] = ['required', 'string', 'max:100'];
        }

        $validated = $request->validate($rules);

        // Untuk Reimbursement, pakai rekening pengaju yang sudah ada
        if (! $isDirectPayment) {
            $validated['formulir_account_name'] = $submission->user->name ?? null;
            $validated['formulir_account_number'] = $submission->account_number;
            $validated['formulir_bank_name'] = $submission->bank_name;
        }

        $validated['formulir_filled_at'] = now();

        $submission->update($validated);

        SubmissionPdfService::buildMergedPdf($submission->fresh());

        return back()->with('success', 'Formulir Pertanggungan Beban berhasil disimpan.');
    }
}
