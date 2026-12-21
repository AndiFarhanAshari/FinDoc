<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Services\SubmissionPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DocumentPreviewController extends Controller
{
    /**
     * Preview a submission file inline in browser without forcing download.
     *
     * fileKey can be: 'merged' | 'attachment:{index}' | 'result' | 'stage_file:{stageId}' | 'stage_revision:{stageId}'
     */
    public function __invoke(Request $request, Submission $submission, string $fileKey = 'merged')
    {
        // Authorization: Admin can view any, User only their own
        Gate::authorize('downloadFile', $submission);

        [$type, $param] = array_pad(explode(':', $fileKey, 2), 2, null);

        [$path, $filename] = match ($type) {
            'merged' => $this->resolveMergedPdf($submission),
            'attachment' => $this->resolveAttachment($submission, (int) $param),
            'result' => [$submission->result_file_path, basename($submission->result_file_path ?? 'hasil.pdf')],
            'stage_file' => $this->resolveStageFile($submission, (int) $param),
            'stage_revision' => $this->resolveStageRevision($submission, (int) $param),
            default => abort(404, 'Tipe berkas tidak dikenal.'),
        };

        abort_if(! $path || ! Storage::disk('private')->exists($path), 404, 'Berkas tidak ditemukan.');

        $mimeType = Storage::disk('private')->mimeType($path) ?? 'application/pdf';

        return Storage::disk('private')->response($path, $filename, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.addslashes($filename).'"',
        ]);
    }

    private function resolveMergedPdf(Submission $submission): array
    {
        if (empty($submission->merged_pdf_path) || ! Storage::disk('private')->exists($submission->merged_pdf_path)) {
            $generatedPath = SubmissionPdfService::buildMergedPdf($submission);
            if ($generatedPath) {
                $submission->refresh();
            }
        }

        $filename = 'dokumen_pertanggungan_'.($submission->no_ktn ? preg_replace('/[^A-Za-z0-9_\-]/', '_', $submission->no_ktn) : $submission->id).'.pdf';

        return [$submission->merged_pdf_path, $filename];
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
