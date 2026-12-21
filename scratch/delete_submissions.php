<?php

use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

$user = User::where('email', 'd3sisteminformasi@user.com')->first();
if ($user) {
    $submissions = Submission::where('user_id', $user->id)->get();
    foreach ($submissions as $sub) {
        if ($sub->original_file_path) {
            Storage::disk('public')->delete($sub->original_file_path);
        }
        if ($sub->result_file_path) {
            Storage::disk('public')->delete($sub->result_file_path);
        }
        if ($sub->attachment_files && is_array($sub->attachment_files)) {
            foreach ($sub->attachment_files as $attachment) {
                Storage::disk('public')->delete($attachment);
            }
        }
        $sub->stages()->delete();
        $sub->delete();
    }
    echo 'Deleted '.$submissions->count()." submissions.\n";
} else {
    echo "User not found.\n";
}
