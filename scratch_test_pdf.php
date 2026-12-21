<?php

use App\Models\Submission;
use App\Services\SubmissionPdfService;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

try {
    $submission = Submission::whereHas('submissionSignatures')->first();
    if ($submission) {
        $result = SubmissionPdfService::buildMergedPdf($submission);
        echo 'Result: '.($result ?? 'null')."\n";
    } else {
        echo "no submission\n";
    }
} catch (Exception $e) {
    echo 'Exception: '.$e->getMessage()."\n";
}
