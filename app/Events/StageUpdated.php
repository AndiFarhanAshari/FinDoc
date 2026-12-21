<?php

namespace App\Events;

use App\Models\Stage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class StageUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public Stage $stage) {}

    public function broadcastOn(): array
    {
        $userId = $this->stage->submission->user_id;

        return [
            new PrivateChannel('submissions.'.$userId),
            new Channel('admin.submissions'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'stage_id' => $this->stage->id,
            'stage_name' => $this->stage->name,
            'status' => $this->stage->status,
            'submission_id' => $this->stage->submission_id,
        ];
    }
}
