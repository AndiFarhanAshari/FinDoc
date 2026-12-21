<?php

namespace App\Events;

use App\Models\SubmissionMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class NewDiscussionMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public SubmissionMessage $message)
    {
        $this->message->loadMissing(['submission', 'user']);
    }

    public function broadcastOn(): array
    {
        $userId = $this->message->submission->user_id;

        return [
            new PrivateChannel('submissions.'.$userId),
            new Channel('admin.submissions'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'submission_id' => $this->message->submission_id,
            'sender_type' => $this->message->sender_type,
            'sender_name' => $this->message->user?->name ?? ($this->message->sender_type === 'ai' ? 'Asisten AI FinDoc' : 'Admin'),
            'message' => $this->message->message,
            'is_escalated' => (bool) $this->message->is_escalated,
            'created_at' => $this->message->created_at->format('d M Y, H:i'),
            'time_ago' => $this->message->created_at->diffForHumans(),
        ];
    }
}
