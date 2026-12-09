<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Arsip extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nomor',
        'informasi',
        'pencipta',
        'keterangan_fisik',
        'tanggal',
        'klasifikasi_id',
        'user_id',
        'level',
        'status',
        'viewers_count',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'viewers_count' => 'integer',
        ];
    }

    public function klasifikasi(): BelongsTo
    {
        return $this->belongsTo(Klasifikasi::class, 'klasifikasi_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lampirans(): HasMany
    {
        return $this->hasMany(Lampiran::class, 'arsip_id');
    }

    public function visitors(): BelongsToMany
    {
        return $this->belongsToMany(Visitor::class, 'visitor_arsips')->withTimestamps();
    }

    /**
     * Scope filter arsip yang memiliki berkas lampiran hilang / 0 KB
     */
    public function scopeWithMissingFiles($query)
    {
        return $query->whereHas('lampirans', function ($q) {
            $q->where('file_size', '<=', 0)->orWhereNull('file_size');
        });
    }

    /**
     * Scope filter arsip yang belum memiliki berkas lampiran sama sekali
     */
    public function scopeWithoutFiles($query)
    {
        return $query->doesntHave('lampirans');
    }

    /**
     * Scope filter arsip yang seluruh berkas lampirannya lengkap dan ada di server
     */
    public function scopeWithCompleteFiles($query)
    {
        return $query->has('lampirans')->whereDoesntHave('lampirans', function ($q) {
            $q->where('file_size', '<=', 0)->orWhereNull('file_size');
        });
    }

    /**
     * Status kelengkapan berkas untuk badge tabel
     * Mengembalikan: 'lengkap' | 'hilang' | 'kosong'
     */
    public function getAttachmentHealthStatusAttribute(): string
    {
        if ($this->lampirans->isEmpty()) {
            return 'kosong';
        }

        $hasMissing = $this->lampirans->contains(function ($l) {
            return $l->file_size <= 0 || !$l->is_file_exists;
        });

        return $hasMissing ? 'hilang' : 'lengkap';
    }

    /**
     * Jumlah berkas lampiran yang hilang / belum ditemukan
     */
    public function getMissingLampiransCountAttribute(): int
    {
        return $this->lampirans->filter(function ($l) {
            return $l->file_size <= 0 || !$l->is_file_exists;
        })->count();
    }
}
