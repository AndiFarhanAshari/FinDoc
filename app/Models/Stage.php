<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $fillable = [
        'submission_id',
        'order',
        'name',
        'description',
        'revision_note',
        'revision_file_path',
        'revision_original_filename',
        'revision_uploaded_at',
        'file_path',
        'original_filename',
        'status',
        'assigned_to',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'revision_uploaded_at' => 'datetime',
        ];
    }

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function notes()
    {
        return $this->hasMany(StageNote::class);
    }

    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function isRevision(): bool
    {
        return $this->status === 'revision';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function hasRevisionFile(): bool
    {
        return ! empty($this->revision_file_path);
    }
}
