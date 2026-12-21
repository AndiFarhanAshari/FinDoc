<?php

namespace App\Services;

use App\Models\Submission;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;

class SubmissionPdfService
{
    /**
     * Build a single merged PDF for the given submission.
     * Page 1   : Formulir Pertanggungan Beban (cover + data pengajuan)
     * Page 2   : Formulir Pertanggungan Kuitansi (only for submission_type = 'kuitansi')
     * Page 3+  : Uploaded attachments (formulir, kuitansi file, invoice, additional).
     */
    public static function buildMergedPdf(Submission $submission): ?string
    {
        try {
            $submission->loadMissing(['user', 'stages', 'submissionSignatures']);

            // 1. Generate Cover Page PDF using DomPDF
            $coverHtml = view('pdf.submission_cover', ['submission' => $submission])->render();
            $coverPdfContent = Pdf::loadHTML($coverHtml)
                ->setPaper('a4', 'portrait')
                ->output();

            $tempCoverFile = tempnam(sys_get_temp_dir(), 'findoc_cover_').'.pdf';
            file_put_contents($tempCoverFile, $coverPdfContent);

            // 2. Initialize FPDI
            $fpdi = new Fpdi;
            $fpdi->SetAutoPageBreak(false);

            // 3. Import Cover Page
            $coverPageCount = $fpdi->setSourceFile($tempCoverFile);
            for ($pageNo = 1; $pageNo <= $coverPageCount; $pageNo++) {
                $tpl = $fpdi->importPage($pageNo);
                $size = $fpdi->getTemplateSize($tpl);
                $fpdi->AddPage($size['orientation'] ?? 'P', [$size['width'], $size['height']]);
                $fpdi->useTemplate($tpl);
            }
            @unlink($tempCoverFile);

            // 3b. If submission type is 'kuitansi', insert Formulir Pertanggungan Kuitansi as page 2
            if (($submission->submission_type ?? '') === 'kuitansi') {
                $kuitansiHtml = view('pdf.kuitansi_cover', ['submission' => $submission])->render();
                $kuitansiPdfContent = Pdf::loadHTML($kuitansiHtml)
                    ->setPaper('a4', 'portrait')
                    ->output();

                $tempKuitansiFile = tempnam(sys_get_temp_dir(), 'findoc_kuitansi_').'.pdf';
                file_put_contents($tempKuitansiFile, $kuitansiPdfContent);

                try {
                    $kuitansiPageCount = $fpdi->setSourceFile($tempKuitansiFile);
                    for ($pageNo = 1; $pageNo <= $kuitansiPageCount; $pageNo++) {
                        $tpl = $fpdi->importPage($pageNo);
                        $size = $fpdi->getTemplateSize($tpl);
                        $fpdi->AddPage($size['orientation'] ?? 'P', [$size['width'], $size['height']]);
                        $fpdi->useTemplate($tpl);
                    }
                } catch (\Throwable $kuitansiError) {
                    Log::warning("FinDoc: Error inserting kuitansi page for submission {$submission->id}: ".$kuitansiError->getMessage());
                } finally {
                    @unlink($tempKuitansiFile);
                }
            }

            // 4. Import Attachments in order
            $attachments = $submission->attachment_files ?? [];

            // Sort attachments: formulir -> kuitansi -> invoice -> additional / others
            usort($attachments, function ($a, $b) {
                $orderMap = ['formulir' => 1, 'kuitansi' => 2, 'invoice' => 3, 'additional' => 4];
                $orderA = $orderMap[$a['type'] ?? ''] ?? 5;
                $orderB = $orderMap[$b['type'] ?? ''] ?? 5;

                return $orderA <=> $orderB;
            });

            foreach ($attachments as $attachment) {
                $path = $attachment['path'] ?? null;
                if (! $path || ! Storage::disk('private')->exists($path)) {
                    continue;
                }

                $fullPath = Storage::disk('private')->path($path);
                $ext = strtolower(pathinfo($attachment['original_name'] ?? $path, PATHINFO_EXTENSION));

                if ($ext === 'pdf') {
                    try {
                        $pageCount = $fpdi->setSourceFile($fullPath);
                        for ($p = 1; $p <= $pageCount; $p++) {
                            $tpl = $fpdi->importPage($p);
                            $size = $fpdi->getTemplateSize($tpl);
                            $fpdi->AddPage($size['orientation'] ?? 'P', [$size['width'], $size['height']]);
                            $fpdi->useTemplate($tpl);
                        }
                    } catch (\Throwable $pdfError) {
                        Log::warning("FinDoc: Error importing PDF page for submission {$submission->id}: ".$pdfError->getMessage());
                    }
                } elseif (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    if (! extension_loaded('gd')) {
                        Log::warning("FinDoc: Skipping image attachment (GD extension not installed) for submission {$submission->id}: ".($attachment['original_name'] ?? $path));

                        continue;
                    }

                    try {
                        $imageInfo = @getimagesize($fullPath);
                        if ($imageInfo) {
                            $imgWidth = $imageInfo[0];
                            $imgHeight = $imageInfo[1];

                            // Standard A4 dimensions in mm: 210 x 297
                            $pageWidth = 210;
                            $pageHeight = 297;
                            $margin = 15;
                            $maxW = $pageWidth - ($margin * 2);
                            $maxH = $pageHeight - ($margin * 2);

                            $ratio = min($maxW / $imgWidth, $maxH / $imgHeight);
                            $renderW = $imgWidth * $ratio;
                            $renderH = $imgHeight * $ratio;

                            $posX = ($pageWidth - $renderW) / 2;
                            $posY = ($pageHeight - $renderH) / 2;

                            $fpdi->AddPage('P', 'A4');
                            $fpdi->Image($fullPath, $posX, $posY, $renderW, $renderH);
                        }
                    } catch (\Throwable $imgError) {
                        Log::warning("FinDoc: Error embedding image for submission {$submission->id}: ".$imgError->getMessage());
                    }
                }
            }

            // 5. Output merged PDF to storage
            $mergedRelativePath = "submissions/merged/{$submission->id}/dokumen_pertanggungan_{$submission->id}.pdf";
            $mergedContent = $fpdi->Output('S');

            Storage::disk('private')->put($mergedRelativePath, $mergedContent);

            $submission->updateQuietly([
                'merged_pdf_path' => $mergedRelativePath,
            ]);

            return $mergedRelativePath;
        } catch (\Throwable $e) {
            Log::error("FinDoc: Failed to generate merged PDF for submission {$submission->id}: ".$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }
}
