<?php

namespace App\Events;

use App\Models\Submission;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class SubmissionUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public Submission $submission) {}

    public function broadcastOn(): array
    {
        return [
            // Channel privat per user (hanya pengguna yang bersangkutan)
            new PrivateChannel('submissions.'.$this->submission->user_id),
            // Channel untuk admin (semua admin bisa dengar)
            new Channel('admin.submissions'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'submission_id' => $this->submission->id,
            'status' => $this->submission->status,
            'current_stage' => $this->submission->current_stage,
        ];
    }
}
