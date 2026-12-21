<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    /**
     * Log a general activity event.
     *
     * @param  string  $action  Short machine-readable action key
     * @param  string  $description  Human-readable description (in Bahasa Indonesia)
     * @param  int|null  $submissionId  Related submission ID
     * @param  array|null  $oldValues  State before the change
     * @param  array|null  $newValues  State after the change
     */
    public static function log(
        string $action,
        string $description,
        ?int $submissionId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): AuditLog {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'submission_id' => $submissionId,
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log a submission status change.
     */
    public static function logStatusChange(
        int $submissionId,
        string $oldStatus,
        string $newStatus,
        ?string $extra = null
    ): AuditLog {
        $statusLabels = [
            'pending' => 'Menunggu',
            'in_review' => 'Diproses',
            'revision' => 'Revisi',
            'rejected' => 'Ditolak',
            'completed' => 'Selesai',
        ];

        $from = $statusLabels[$oldStatus] ?? $oldStatus;
        $to = $statusLabels[$newStatus] ?? $newStatus;

        $description = "Status berubah dari \"{$from}\" menjadi \"{$to}\"";
        if ($extra) {
            $description .= ". {$extra}";
        }

        return self::log(
            action: 'status_changed',
            description: $description,
            submissionId: $submissionId,
            oldValues: ['status' => $oldStatus],
            newValues: ['status' => $newStatus],
        );
    }

    /**
     * Log a file download event.
     */
    public static function logFileDownload(int $submissionId, string $filename): AuditLog
    {
        return self::log(
            action: 'file_downloaded',
            description: "Berkas \"{$filename}\" diunduh.",
            submissionId: $submissionId,
            newValues: ['filename' => $filename],
        );
    }
}
