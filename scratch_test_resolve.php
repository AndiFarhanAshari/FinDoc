<?php

use App\Models\Submission;
use App\Services\SubmissionPdfService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Storage;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

try {
    $submission = Submission::whereHas('submissionSignatures')->first();
    if ($submission) {
        $submission->updateQuietly(['merged_pdf_path' => null]);

        $generatedPath = SubmissionPdfService::buildMergedPdf($submission);
        if ($generatedPath) {
            $submission->refresh();
        }

        echo 'Generated: '.$generatedPath."\n";
        echo 'Model path: '.$submission->merged_pdf_path."\n";
        echo 'Exists: '.(Storage::disk('private')->exists($submission->merged_pdf_path) ? 'Yes' : 'No')."\n";
    } else {
        echo "no submission\n";
    }
} catch (Exception $e) {
    echo 'Exception: '.$e->getMessage()."\n";
}
