<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionSignature extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'user_id',
        'position',
        'signature_id',
        'signature_image_path',
        'signed_at',
        'status',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function signature(): BelongsTo
    {
        return $this->belongsTo(Signature::class);
    }

    public function positionTitle(): string
    {
        return match ($this->position) {
            'kaur' => 'KaUr Keuangan dan SDM FIT',
            'wadek2' => 'Wakil Dekan II',
            default => strtoupper($this->position),
        };
    }
}
