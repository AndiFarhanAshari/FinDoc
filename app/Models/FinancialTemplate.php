<?php

namespace App\Models;

use Database\Factories\FinancialTemplateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialTemplate extends Model
{
    /** @use HasFactory<FinancialTemplateFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'file_type',
        'file_path',
        'original_filename',
    ];

    /**
     * Returns the Material Symbols icon name for this template's file type.
     */
    public function getIconAttribute(): string
    {
        return match ($this->file_type) {
            'word' => 'description',
            'excel' => 'table_chart',
            'pdf' => 'picture_as_pdf',
            'image' => 'image',
            default => 'insert_drive_file',
        };
    }

    /**
     * Returns a Tailwind colour class set for the icon based on file type.
     */
    public function getIconColorAttribute(): string
    {
        return match ($this->file_type) {
            'word' => 'text-blue-600',
            'excel' => 'text-emerald-600',
            'pdf' => 'text-red-500',
            'image' => 'text-violet-500',
            default => 'text-on-surface-variant',
        };
    }

    /**
     * Human-readable label for the file type.
     */
    public function getFileTypeLabelAttribute(): string
    {
        return match ($this->file_type) {
            'word' => 'Word',
            'excel' => 'Excel',
            'pdf' => 'PDF',
            'image' => 'Gambar',
            default => 'File',
        };
    }
}
