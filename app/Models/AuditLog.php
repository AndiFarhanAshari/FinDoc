<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public const UPDATED_AT = null; // no updated_at column

    protected $fillable = [
        'user_id',
        'submission_id',
        'action',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Human-readable label for an action.
     */
    public function actionLabel(): string
    {
        return match ($this->action) {
            'submission_created' => 'Pengajuan Dibuat',
            'status_changed' => 'Status Berubah',
            'revision_requested' => 'Revisi Diminta',
            'revision_cancelled' => 'Revisi Dibatalkan',
            'rejection' => 'Pengajuan Ditolak',
            'rejection_cancelled' => 'Penolakan Dibatalkan',
            'stage_updated' => 'Tahap Diperbarui',
            'note_added' => 'Catatan Ditambahkan',
            'file_downloaded' => 'Berkas Diunduh',
            'result_uploaded' => 'Berkas Hasil Diunggah',
            default => ucfirst(str_replace('_', ' ', $this->action)),
        };
    }

    /**
     * Icon for timeline display.
     */
    public function actionIcon(): string
    {
        return match ($this->action) {
            'submission_created' => 'add_circle',
            'status_changed' => 'swap_horiz',
            'revision_requested' => 'edit_note',
            'revision_cancelled' => 'undo',
            'rejection' => 'cancel',
            'rejection_cancelled' => 'restart_alt',
            'stage_updated' => 'task_alt',
            'note_added' => 'comment',
            'file_downloaded' => 'download',
            'result_uploaded' => 'upload_file',
            default => 'info',
        };
    }
}
