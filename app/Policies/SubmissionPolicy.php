<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    /**
     * Admin fakultas dapat mengunduh semua berkas.
     * User hanya dapat mengunduh berkas miliknya sendiri.
     */
    public function downloadFile(User $user, Submission $submission): bool
    {
        if (in_array($user->role, ['admin', 'otorisator'])) {
            return true;
        }

        return $user->id === $submission->user_id;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'otorisator']);
    }

    public function view(User $user, Submission $submission): bool
    {
        if (in_array($user->role, ['admin', 'otorisator'])) {
            return true;
        }

        return $user->id === $submission->user_id;
    }
}
