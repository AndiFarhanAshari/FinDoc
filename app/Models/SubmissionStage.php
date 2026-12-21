<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionStage extends Model
{
    protected $fillable = [
        'submission_id',
        'stage_number',
        'stage_name',
        'description',
        'file_path',
        'original_filename',
        'status',
        'updated_by',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }
}
