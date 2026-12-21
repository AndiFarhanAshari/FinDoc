<?php

use App\Models\Submission;
use App\Services\SubmissionPdfService;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

try {
    $submission = Submission::where('document_type', 'like', '%Percobaan 4%')->first();
    if ($submission) {
        echo 'Found submission ID: '.$submission->id."\n";
        $generatedPath = SubmissionPdfService::buildMergedPdf($submission);
        echo 'Generated: '.($generatedPath ?? 'null')."\n";
        if (! $generatedPath) {
            echo "Error generating PDF!\n";
        }
    } else {
        echo "Submission not found\n";
    }
} catch (Exception $e) {
    echo 'Exception: '.$e->getMessage()."\n";
}
