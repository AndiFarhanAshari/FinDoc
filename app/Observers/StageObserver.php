<?php

namespace App\Observers;

use App\Models\Stage;
use App\Services\AuditLogService;

class StageObserver
{
    /**
     * Log stage status updates.
     */
    public function updated(Stage $stage): void
    {
        if (! $stage->wasChanged('status')) {
            return;
        }

        $statusLabels = [
            'pending' => 'Menunggu',
            'in_progress' => 'Sedang Diproses',
            'completed' => 'Selesai',
            'revision' => 'Revisi',
            'rejected' => 'Ditolak',
        ];

        $oldStatus = $statusLabels[$stage->getOriginal('status')] ?? $stage->getOriginal('status');
        $newStatus = $statusLabels[$stage->status] ?? $stage->status;

        $description = "Tahap \"{$stage->name}\" (Urutan #{$stage->order}): status berubah dari \"{$oldStatus}\" menjadi \"{$newStatus}\".";

        if ($stage->status === 'revision' && $stage->revision_note) {
            $description .= " Catatan revisi: {$stage->revision_note}";
        }

        AuditLogService::log(
            action: 'stage_updated',
            description: $description,
            submissionId: $stage->submission_id,
            oldValues: ['stage_id' => $stage->id, 'status' => $stage->getOriginal('status')],
            newValues: ['stage_id' => $stage->id, 'status' => $stage->status],
        );
    }
}
