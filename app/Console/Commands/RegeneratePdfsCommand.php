<?php

namespace App\Console\Commands;

use App\Models\Submission;
use App\Services\SubmissionPdfService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('findoc:regenerate-pdfs')]
#[Description('Regenerate all submission PDFs to apply the latest template changes')]
class RegeneratePdfsCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai regenerasi PDF...');

        $submissions = Submission::with(['user', 'stages'])->get();
        $bar = $this->output->createProgressBar(count($submissions));

        $successCount = 0;
        $failCount = 0;

        foreach ($submissions as $submission) {
            try {
                SubmissionPdfService::buildMergedPdf($submission);
                $successCount++;
            } catch (\Throwable $e) {
                $this->error("\n Gagal regenerate PDF untuk ID #{$submission->id}: {$e->getMessage()}");
                $failCount++;
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("Selesai! Berhasil: {$successCount}, Gagal: {$failCount}");
    }
}
