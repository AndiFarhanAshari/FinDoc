<?php

namespace App\Models;

use Database\Factories\AgendaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agenda extends Model
{
    /** @use HasFactory<AgendaFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_kegiatan',
        'jenis_kegiatan',
        'tanggal',
        'waktu',
        'lokasi',
        'deskripsi',
        'status',
        'dokumentasi_files',
        'anggaran',
        'keterangan_hasil',
        'completed_at',
        'alasan_pembatalan',
        'cancelled_at',
        'otorisator_id',
        'alasan_penolakan',
        'otorisator_action_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'anggaran' => 'decimal:2',
            'dokumentasi_files' => 'array',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'otorisator_action_at' => 'datetime',
        ];
    }

    /** Label jenis kegiatan. */
    public const JENIS_KEGIATAN = [
        'rapat' => 'Rapat',
        'perjalanan_dinas' => 'Kunjungan / Perjalanan Dinas',
        'workshop_seminar' => 'Workshop / Seminar',
        'logistik' => 'Logistik',
        'lainnya' => 'Lainnya',
    ];

    /** Label status agenda. */
    public const STATUS_LABELS = [
        'menunggu' => 'Menunggu',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
        'selesai' => 'Selesai',
    ];

    // =========================================================
    // Relasi
    // =========================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class)->latest();
    }

    public function otorisator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'otorisator_id');
    }

    // =========================================================
    // Helper Status
    // =========================================================

    public function isPending(): bool
    {
        return $this->status === 'menunggu';
    }

    public function isAccepted(): bool
    {
        return $this->status === 'diterima';
    }

    public function isRejected(): bool
    {
        return $this->status === 'ditolak';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'dibatalkan';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'selesai';
    }

    /** Agenda boleh dihapus user hanya saat ditolak atau dibatalkan. */
    public function canBeDeleted(): bool
    {
        return $this->isRejected() || $this->isCancelled();
    }

    /** Agenda bisa diselesaikan hanya saat sudah diterima. */
    public function canBeCompleted(): bool
    {
        return $this->isAccepted();
    }

    /** Agenda bisa dibatalkan hanya saat sudah diterima. */
    public function canBeCancelled(): bool
    {
        return $this->isAccepted();
    }

    /** Agenda siap untuk pertanggungan. */
    public function canBePertanggunkan(): bool
    {
        return $this->isCompleted();
    }

    /** Label jenis kegiatan yang sudah diformat. */
    public function jenisKegiatanLabel(): string
    {
        return self::JENIS_KEGIATAN[$this->jenis_kegiatan] ?? $this->jenis_kegiatan;
    }

    /** Label status yang sudah diformat. */
    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    // =========================================================
    // Query Scopes
    // =========================================================

    /**
     * Filter berdasarkan search, status, dan jenis kegiatan.
     *
     * @param  array{search?: string, status?: string, jenis?: string, sort?: string}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? null, function (Builder $q, string $search) {
            $q->where(function (Builder $inner) use ($search) {
                $inner->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        });

        $query->when($filters['status'] ?? null, function (Builder $q, string $status) {
            $q->where('status', $status);
        });

        $query->when($filters['jenis'] ?? null, function (Builder $q, string $jenis) {
            $q->where('jenis_kegiatan', $jenis);
        });
    }
}
