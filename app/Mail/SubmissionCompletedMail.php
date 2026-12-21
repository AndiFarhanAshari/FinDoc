<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubmissionCompletedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Submission $submission)
    {
        $this->submission->loadMissing('user');
    }

    public function envelope(): Envelope
    {
        $noKtn = $this->submission->no_ktn ? " (No. KTN: {$this->submission->no_ktn})" : '';

        return new Envelope(
            subject: "[FinDoc] Pengajuan Selesai: {$this->submission->document_type}{$noKtn}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.submission-completed',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
