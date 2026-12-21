<?php

namespace App\Http\Controllers\User;

use App\Events\SubmissionUpdated;
use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Submission;
use App\Services\SubmissionPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    /** Halaman daftar pengajuan milik user */
    public function index(Request $request)
    {
        $query = auth()->user()->submissions()->with('stages');

        // Filter: search by document_type or no_ktn
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('document_type', 'like', "%{$search}%")
                    ->orWhere('no_ktn', 'like', "%{$search}%");
            });
        }

        // Filter: status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Sort: newest (default) or oldest
        $sort = $request->input('sort', 'newest');
        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        $submissions = $query->paginate(10)->withQueryString();

        return view('user.submissions.index', compact('submissions'));
    }

    /** Halaman pilih jenis pertanggungan */
    public function selectType(Request $request)
    {
        $agenda = null;
        if ($agendaId = $request->query('agenda_id')) {
            $agenda = Agenda::where('id', $agendaId)
                ->where('user_id', auth()->id())
                ->where('status', 'selesai')
                ->first();
        }

        return view('user.submissions.select-type', compact('agenda'));
    }

    /** Form Pertanggungan Kuitansi */
    public function createKuitansi(Request $request)
    {
        $agenda = null;
        if ($agendaId = $request->query('agenda_id')) {
            $agenda = Agenda::where('id', $agendaId)
                ->where('user_id', auth()->id())
                ->where('status', 'selesai')
                ->first();
        }

        return view('user.submissions.create-kuitansi', compact('agenda'));
    }

    /** Form Pertanggungan Asprak & Honor — sementara gunakan form kuitansi */
    public function createAsprakHonor(Request $request)
    {
        $agenda = null;
        if ($agendaId = $request->query('agenda_id')) {
            $agenda = Agenda::where('id', $agendaId)
                ->where('user_id', auth()->id())
                ->where('status', 'selesai')
                ->first();
        }

        $jenisPertanggungan = 'Honor Dosen LB';

        return view('user.submissions.create-kuitansi', compact('agenda', 'jenisPertanggungan'));
    }

    /** Form Pertanggungan Narasumber/Pembicara — sementara gunakan form kuitansi */
    public function createNarasumber(Request $request)
    {
        $agenda = null;
        if ($agendaId = $request->query('agenda_id')) {
            $agenda = Agenda::where('id', $agendaId)
                ->where('user_id', auth()->id())
                ->where('status', 'selesai')
                ->first();
        }

        $jenisPertanggungan = 'Narasumber / Pembicara';

        return view('user.submissions.create-kuitansi', compact('agenda', 'jenisPertanggungan'));
    }

    /**
     * Proses simpan pengajuan baru dengan file lampiran opsional.
     * Pengajuan langsung diterima (in_review) dan 5 tahapan dibuat otomatis.
     */
    public function store(Request $request)
    {
        $submissionType = $request->input('submission_type', 'kuitansi');
        $category = $request->input('category');

        $request->validate([
            'submission_type' => 'required|in:kuitansi,asprak_honor,narasumber',
            'document_type' => 'required|string|max:100',
            'tanggal_ktn' => 'required|date',
            'nominal' => 'required|numeric|min:0',
            'payment_method' => 'nullable|in:reimbursement,direct_payment',
            'bank_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:50',
            'category' => 'nullable|in:konsumsi,barang',
            'no_ktn' => 'nullable|string|max:100',
            'budget_details' => 'nullable|array',
            'budget_details.*.deskripsi' => 'nullable|string|max:255',
            'budget_details.*.no_ktn' => 'nullable|string|max:100',
            'budget_details.*.harga' => 'nullable|numeric|min:0',
            'budget_details.*.jumlah' => 'nullable|integer|min:0',
            // File uploads
            'file_formulir' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'file_kuitansi' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'file_invoice' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'file_daftar_hadir' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'file_form_kebutuhan' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'files' => 'nullable|array|max:30',
            'files.*' => 'file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            // Applicant signature (optional in API/legacy tests, submitted via UI for kuitansi)
            'applicant_signature_type' => 'nullable|in:upload,canvas',
            'applicant_signature_image' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp|max:2048',
            'applicant_signature_canvas' => 'nullable|string',
        ]);

        $paymentMethod = $request->input('payment_method', 'reimbursement') ?? 'reimbursement';
        $isDirectPayment = $paymentMethod === 'direct_payment';

        // Hitung nominal dari budget_details jika tidak diisi manual
        $nominal = $request->input('nominal', 0);
        if (! $nominal && $request->has('budget_details')) {
            $nominal = collect($request->input('budget_details', []))
                ->sum(fn ($row) => ($row['harga'] ?? 0) * ($row['jumlah'] ?? 0));
        }

        // Filter budget_details: hapus baris kosong, sertakan no_ktn per baris
        $budgetDetails = collect($request->input('budget_details', []))
            ->filter(fn ($row) => ! empty($row['deskripsi']) || ($row['harga'] ?? 0) > 0)
            ->map(fn ($row) => [
                'deskripsi' => $row['deskripsi'] ?? '',
                'no_ktn' => $row['no_ktn'] ?? null,
                'harga' => (float) ($row['harga'] ?? 0),
                'jumlah' => (int) ($row['jumlah'] ?? 0),
                'subtotal' => (float) ($row['harga'] ?? 0) * (int) ($row['jumlah'] ?? 0),
            ])
            ->values()
            ->all();

        // Ambil no_ktn dari field utama, atau dari baris pertama budget_details yang terisi
        $noKtn = $request->input('no_ktn');
        if (empty($noKtn) && ! empty($budgetDetails)) {
            $noKtn = collect($budgetDetails)
                ->pluck('no_ktn')
                ->filter()
                ->first();
        }

        $submission = Submission::create([
            'user_id' => auth()->id(),
            'agenda_id' => $request->input('agenda_id') ?: null,
            'submission_type' => $submissionType,
            'category' => $category,
            'document_type' => $request->document_type,
            'no_ktn' => $noKtn ?: null,
            'tanggal_ktn' => $request->tanggal_ktn,
            'nominal' => $nominal,
            'payment_method' => $paymentMethod,
            'bank_name' => $isDirectPayment ? null : $request->bank_name,
            'account_number' => $isDirectPayment ? null : $request->account_number,
            'period' => $request->period ?? '',
            'notes' => $request->notes,
            'budget_details' => $budgetDetails ?: null,
            'status' => 'in_review',
        ]);

        // Simpan file lampiran
        $attachmentPaths = [];

        if ($request->hasFile('file_formulir')) {
            $file = $request->file('file_formulir');
            $path = $file->store("submissions/attachments/{$submission->id}", 'private');
            $attachmentPaths[] = [
                'type' => 'formulir',
                'label' => 'Formulir Pertanggungan',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        if ($request->hasFile('file_kuitansi')) {
            $file = $request->file('file_kuitansi');
            $path = $file->store("submissions/attachments/{$submission->id}", 'private');
            $attachmentPaths[] = [
                'type' => 'kuitansi',
                'label' => 'Kuitansi',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        if ($request->hasFile('file_invoice')) {
            $file = $request->file('file_invoice');
            $path = $file->store("submissions/attachments/{$submission->id}", 'private');
            $attachmentPaths[] = [
                'type' => 'invoice',
                'label' => 'Invoice',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        // File kondisional berdasar kategori
        if ($request->hasFile('file_daftar_hadir')) {
            $file = $request->file('file_daftar_hadir');
            $path = $file->store("submissions/attachments/{$submission->id}", 'private');
            $attachmentPaths[] = [
                'type' => 'daftar_hadir',
                'label' => 'Daftar Hadir',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        if ($request->hasFile('file_form_kebutuhan')) {
            $file = $request->file('file_form_kebutuhan');
            $path = $file->store("submissions/attachments/{$submission->id}", 'private');
            $attachmentPaths[] = [
                'type' => 'form_kebutuhan',
                'label' => 'Form Kebutuhan Barang/Jasa',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store("submissions/attachments/{$submission->id}", 'private');
                $attachmentPaths[] = [
                    'type' => 'additional',
                    'label' => 'File Tambahan',
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        // Otomatis tambahkan dokumentasi agenda sebagai file tambahan
        if ($submission->agenda_id) {
            $agenda = Agenda::find($submission->agenda_id);

            if ($agenda && ! empty($agenda->dokumentasi_files)) {
                foreach ($agenda->dokumentasi_files as $dok) {
                    if (empty($dok['path'])) {
                        continue;
                    }

                    if (Storage::disk('private')->exists($dok['path'])) {
                        $ext = pathinfo($dok['original_name'] ?? '', PATHINFO_EXTENSION);
                        $newPath = "submissions/attachments/{$submission->id}/".uniqid('dok_').($ext ? '.'.$ext : '');
                        Storage::disk('private')->copy($dok['path'], $newPath);

                        $attachmentPaths[] = [
                            'type' => 'additional',
                            'label' => 'Dokumentasi Agenda',
                            'path' => $newPath,
                            'original_name' => $dok['original_name'] ?? basename($dok['path']),
                            'size' => Storage::disk('private')->size($newPath),
                            'mime' => $dok['mime'] ?? 'application/octet-stream',
                        ];
                    }
                }
            }
        }

        if (! empty($attachmentPaths)) {
            $submission->update(['attachment_files' => $attachmentPaths]);
        }

        // Simpan tanda tangan pengaju jika ada (Upload Gambar atau Canvas Tulis Langsung)
        $signatureType = $request->input('applicant_signature_type');
        if ($signatureType === 'upload' && $request->hasFile('applicant_signature_image')) {
            $sigFile = $request->file('applicant_signature_image');
            $ext = $sigFile->getClientOriginalExtension() ?: 'png';
            $sigPath = $sigFile->storeAs(
                "submissions/signatures/{$submission->id}",
                Str::uuid().'.'.$ext,
                'private'
            );
            $submission->update(['applicant_signature_path' => $sigPath]);
        } elseif ($signatureType === 'canvas' && $request->filled('applicant_signature_canvas')) {
            $canvasData = preg_replace('/^data:image\/\w+;base64,/', '', $request->input('applicant_signature_canvas'));
            $imageData = base64_decode($canvasData, true);
            if ($imageData !== false && $imageData !== '') {
                $sigPath = "submissions/signatures/{$submission->id}/".Str::uuid().'.png';
                Storage::disk('private')->put($sigPath, $imageData);
                $submission->update(['applicant_signature_path' => $sigPath]);
            }
        }

        // Buat 5 tahapan secara otomatis, tahap pertama langsung in_progress
        foreach (Submission::STAGES as $order => $name) {
            $submission->stages()->create([
                'order' => $order,
                'name' => $name,
                'status' => $order === 1 ? 'in_progress' : 'pending',
                'started_at' => $order === 1 ? now() : null,
            ]);
        }

        // Buat PDF Gabungan (Cover + Berkas Lampiran)
        SubmissionPdfService::buildMergedPdf($submission);

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('user.documents.show', $submission)
            ->with('success', 'Pengajuan berhasil dikirim, harap menyerahkan dokumen fisik ke ruangan SDM FIT');
    }

    /** Detail & timeline */
    public function show(Submission $submission)
    {
        abort_unless($submission->user_id === auth()->id(), 403);
        $submission->load(['stages', 'agenda']);

        return view('user.submissions.show', compact('submission'));
    }

    /**
     * Update data pengajuan (nama dokumen, no ktn, tanggal, nominal)
     * dan ganti lampiran jika ada file baru yang diupload.
     */
    public function update(Request $request, Submission $submission)
    {
        abort_unless($submission->user_id === auth()->id(), 403);

        $request->validate([
            'document_type' => 'required|string|max:100',
            'no_ktn' => 'required|string|max:100',
            'tanggal_ktn' => 'required|date',
            'nominal' => 'required|numeric|min:0',
            'payment_method' => 'nullable|in:reimbursement,direct_payment',
            'bank_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:50',
            'file_formulir' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'file_kuitansi' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'file_invoice' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'files' => 'nullable|array|max:20',
            'files.*' => 'file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:10240',
            'delete_types' => 'nullable|array',
            'delete_types.*' => 'string',
            'delete_attachment_paths' => 'nullable|array',
            'delete_attachment_paths.*' => 'string',
        ]);

        $paymentMethod = $request->input('payment_method', $submission->payment_method ?? 'reimbursement') ?? 'reimbursement';
        $isDirectPayment = $paymentMethod === 'direct_payment';

        $submission->update([
            'document_type' => $request->document_type,
            'no_ktn' => $request->no_ktn,
            'tanggal_ktn' => $request->tanggal_ktn,
            'nominal' => $request->nominal,
            'payment_method' => $paymentMethod,
            'bank_name' => $isDirectPayment ? null : $request->bank_name,
            'account_number' => $isDirectPayment ? null : $request->account_number,
        ]);

        $attachments = $submission->attachment_files ?? [];
        $deleteTypes = $request->input('delete_types', []);
        $deletePaths = $request->input('delete_attachment_paths', []);

        // Filter and delete old files that are explicitly removed or replaced
        $filtered = [];
        foreach ($attachments as $att) {
            $type = $att['type'] ?? 'additional';
            $path = $att['path'] ?? '';

            $shouldDelete = in_array($type, $deleteTypes, true)
                || in_array($path, $deletePaths, true)
                || ($type === 'formulir' && $request->hasFile('file_formulir'))
                || ($type === 'kuitansi' && $request->hasFile('file_kuitansi'))
                || ($type === 'invoice' && $request->hasFile('file_invoice'));

            if ($shouldDelete) {
                if ($path && Storage::disk('private')->exists($path)) {
                    Storage::disk('private')->delete($path);
                }
            } else {
                $filtered[] = $att;
            }
        }
        $attachments = $filtered;

        // Store new fixed files if uploaded
        if ($request->hasFile('file_formulir')) {
            $file = $request->file('file_formulir');
            $path = $file->store("submissions/attachments/{$submission->id}", 'private');
            $attachments[] = [
                'type' => 'formulir',
                'label' => 'Formulir Pertanggungan',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        if ($request->hasFile('file_kuitansi')) {
            $file = $request->file('file_kuitansi');
            $path = $file->store("submissions/attachments/{$submission->id}", 'private');
            $attachments[] = [
                'type' => 'kuitansi',
                'label' => 'Kuitansi',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        if ($request->hasFile('file_invoice')) {
            $file = $request->file('file_invoice');
            $path = $file->store("submissions/attachments/{$submission->id}", 'private');
            $attachments[] = [
                'type' => 'invoice',
                'label' => 'Invoice',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime' => $file->getMimeType(),
            ];
        }

        // Store new additional files if uploaded
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store("submissions/attachments/{$submission->id}", 'private');
                $attachments[] = [
                    'type' => 'additional',
                    'label' => 'File Tambahan',
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        // Sort attachments by type order (formulir, kuitansi, invoice, additional)
        $typePriority = ['formulir' => 1, 'kuitansi' => 2, 'invoice' => 3, 'additional' => 4];
        usort($attachments, function ($a, $b) use ($typePriority) {
            $pA = $typePriority[$a['type'] ?? 'additional'] ?? 4;
            $pB = $typePriority[$b['type'] ?? 'additional'] ?? 4;

            return $pA <=> $pB;
        });

        $submission->update(['attachment_files' => array_values($attachments)]);

        // Re-build PDF Gabungan jika ada perubahan
        SubmissionPdfService::buildMergedPdf($submission);

        broadcast(new SubmissionUpdated($submission));

        return redirect()->route('user.documents.show', $submission)
            ->with('success', 'Data pengajuan dan berkas berhasil diperbarui.');
    }
}
