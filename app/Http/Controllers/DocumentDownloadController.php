<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentDownloadController extends Controller
{
    /**
     * Download a submission file securely.
     *
     * fileKey can be: 'attachment:{index}' | 'result' | 'stage_file:{stageId}' | 'stage_revision:{stageId}'
     */
    public function __invoke(Request $request, Submission $submission, string $fileKey): StreamedResponse
    {
        // Authorization: Admin can download any, User only their own
        Gate::authorize('downloadFile', $submission);

        [$type, $param] = array_pad(explode(':', $fileKey, 2), 2, null);

        [$path, $filename] = match ($type) {
            'attachment' => $this->resolveAttachment($submission, (int) $param),
            'result' => [$submission->result_file_path, basename($submission->result_file_path ?? '')],
            'stage_file' => $this->resolveStageFile($submission, (int) $param),
            'stage_revision' => $this->resolveStageRevision($submission, (int) $param),
            default => abort(404, 'Tipe berkas tidak dikenal.'),
        };

        abort_if(! $path || ! Storage::disk('private')->exists($path), 404, 'Berkas tidak ditemukan.');

        // Log the download event
        AuditLogService::logFileDownload($submission->id, $filename);

        return Storage::disk('private')->download($path, $filename);
    }

    private function resolveAttachment(Submission $submission, int $index): array
    {
        $files = $submission->attachment_files ?? [];
        abort_unless(isset($files[$index]), 404, 'Lampiran tidak ditemukan.');

        $file = $files[$index];

        return [$file['path'], $file['original_name'] ?? basename($file['path'])];
    }

    private function resolveStageFile(Submission $submission, int $stageId): array
    {
        $stage = $submission->stages()->findOrFail($stageId);

        return [$stage->file_path, $stage->original_filename ?? basename($stage->file_path ?? '')];
    }

    private function resolveStageRevision(Submission $submission, int $stageId): array
    {
        $stage = $submission->stages()->findOrFail($stageId);

        return [
            $stage->revision_file_path,
            $stage->revision_original_filename ?? basename($stage->revision_file_path ?? ''),
        ];
    }
}
