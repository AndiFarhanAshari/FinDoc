<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionMessage extends Model
{
    protected $fillable = [
        'submission_id',
        'user_id',
        'sender_type',
        'message',
        'metadata',
        'is_escalated',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'is_escalated' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isFromUser(): bool
    {
        return $this->sender_type === 'user';
    }

    public function isFromAi(): bool
    {
        return $this->sender_type === 'ai';
    }

    public function isFromAdmin(): bool
    {
        return $this->sender_type === 'admin';
    }
}
