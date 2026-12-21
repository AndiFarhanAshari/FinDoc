<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'user_id',
        'agenda_id',
        'submission_type',
        'category',
        'document_type',
        'no_ktn',
        'tanggal_ktn',
        'nominal',
        'payment_method',
        'bank_name',
        'account_number',
        'period',
        'notes',
        'budget_details',
        'original_file_path',
        'attachment_files',
        'applicant_signature_path',
        'merged_pdf_path',
        'result_file_path',
        'status',
        'current_stage',
        'rejection_reason',
        'revision_reason',
        'completed_at',
        'total_processing_hours',
        'signing_turn',
        'otorisator_action',
        'otorisator_action_by',
        'otorisator_note',
        'otorisator_action_at',
        'is_forwarded_to_user',
        // Formulir Pertanggungan Beban
        'formulir_account_name',
        'formulir_account_number',
        'formulir_bank_name',
        'formulir_approved_by',
        'formulir_known_by',
        'formulir_verified_by',
        'formulir_paid_by',
        'formulir_filled_at',
    ];

    // Tipe pertanggungan yang tersedia
    public const SUBMISSION_TYPES = [
        'kuitansi' => 'Pertanggungan Kuitansi',
        'asprak_honor' => 'Pertanggungan Asprak & Honor',
        'narasumber' => 'Pertanggungan Narasumber/Pembicara',
    ];

    // Kategori untuk pertanggungan kuitansi
    public const CATEGORIES = [
        'konsumsi' => 'Konsumsi',
        'barang' => 'Barang',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'tanggal_ktn' => 'date',
        'nominal' => 'decimal:2',
        'attachment_files' => 'array',
        'budget_details' => 'array',
        'completed_at' => 'datetime',
        'total_processing_hours' => 'decimal:2',
        'otorisator_action_at' => 'datetime',
        'is_forwarded_to_user' => 'boolean',
        'formulir_filled_at' => 'datetime',
    ];

    // Konstanta nama tahap (urut, fixed)
    public const STAGES = [
        1 => 'Verifikasi Berkas',
        2 => 'Pengesahan Tanda Tangan',
        3 => 'Posisi Keuangan Tel-U',
        4 => 'Verifikasi Keuangan Pusat',
        5 => 'Selesai',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agenda()
    {
        return $this->belongsTo(Agenda::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function stages()
    {
        return $this->hasMany(Stage::class)->orderBy('order');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class)->latest();
    }

    public function messages()
    {
        return $this->hasMany(SubmissionMessage::class)->oldest();
    }

    public function currentStage()
    {
        return $this->stages()->where('status', 'in_progress')->first();
    }

    public function submissionSignatures()
    {
        return $this->hasMany(SubmissionSignature::class);
    }

    public function otorisatorActionBy()
    {
        return $this->belongsTo(User::class, 'otorisator_action_by');
    }

    public function kaurSignature()
    {
        return $this->submissionSignatures()->where('position', 'kaur')->where('status', 'completed')->first();
    }

    public function wadek2Signature()
    {
        return $this->submissionSignatures()->where('position', 'wadek2')->where('status', 'completed')->first();
    }

    public function isWaitingForOtorisator(): bool
    {
        $stage2 = $this->stages->firstWhere('order', 2);

        return $stage2 && $stage2->status === 'in_progress' && in_array($this->signing_turn, ['kaur', 'wadek2']);
    }

    public function isSigningTurnFor(User $user): bool
    {
        if (! $user->isOtorisator() || ! $this->isWaitingForOtorisator()) {
            return false;
        }

        return $this->signing_turn === $user->position;
    }

    public function hasPendingOtorisatorAction(): bool
    {
        return ! empty($this->otorisator_action) && ! $this->is_forwarded_to_user;
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return in_array($this->status, ['in_review', 'completed']);
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isRevision(): bool
    {
        return $this->status === 'revision';
    }

    public function hasFormulirFilled(): bool
    {
        return ! empty($this->formulir_filled_at);
    }
}
