<?php

namespace App\Observers;

use App\Mail\RevisionRequestedMail;
use App\Mail\SubmissionCompletedMail;
use App\Mail\SubmissionRejectedMail;
use App\Models\Submission;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Mail;

class SubmissionObserver
{
    /**
     * Log when a submission is first created.
     */
    public function created(Submission $submission): void
    {
        AuditLogService::log(
            action: 'submission_created',
            description: "Pengajuan dokumen \"{$submission->document_type}\" (No. KTN: {$submission->no_ktn}) berhasil dibuat.",
            submissionId: $submission->id,
            newValues: [
                'document_type' => $submission->document_type,
                'no_ktn' => $submission->no_ktn,
                'nominal' => $submission->nominal,
                'status' => $submission->status,
            ],
        );
    }

    /**
     * Log status changes and dispatch automated email notifications.
     */
    public function updated(Submission $submission): void
    {
        // Track status changes
        if ($submission->wasChanged('status')) {
            $oldStatus = $submission->getOriginal('status');
            $newStatus = $submission->status;

            $extra = null;

            if ($newStatus === 'revision') {
                $extra = 'Alasan: '.($submission->revision_reason ?? '-');
            } elseif ($newStatus === 'rejected') {
                $extra = 'Alasan: '.($submission->rejection_reason ?? '-');
            } elseif ($newStatus === 'completed') {
                $extra = 'Dokumen telah selesai diproses.';
            }

            AuditLogService::logStatusChange(
                submissionId: $submission->id,
                oldStatus: $oldStatus,
                newStatus: $newStatus,
                extra: $extra,
            );

            // Automated email notifications
            $submission->loadMissing('user');
            if ($userEmail = $submission->user?->email) {
                if ($newStatus === 'revision') {
                    Mail::to($userEmail)->queue(new RevisionRequestedMail($submission));
                } elseif ($newStatus === 'rejected') {
                    Mail::to($userEmail)->queue(new SubmissionRejectedMail($submission));
                } elseif ($newStatus === 'completed') {
                    Mail::to($userEmail)->queue(new SubmissionCompletedMail($submission));
                }
            }
        }
    }
}
