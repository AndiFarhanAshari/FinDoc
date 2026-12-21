<?php

use App\Models\Submission;
use Illuminate\Support\Facades\Broadcast;

// Hanya pengguna yang memiliki submission ini yang bisa subscribe
Broadcast::channel('submissions.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
