<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lampiran extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'arsip_id',
        'original_name',
        'file_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(VisitorDownload::class, 'lampiran_id');
    }

    public function getIsImageAttribute(): bool
    {
        $mime = strtolower($this->mime_type ?? '');
        if (str_starts_with($mime, 'image/')) {
            return true;
        }

        $ext = strtolower(pathinfo($this->original_name ?? $this->file_path, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp']);
    }

    public function getIsPdfAttribute(): bool
    {
        $mime = strtolower($this->mime_type ?? '');
        if (str_contains($mime, 'pdf')) {
            return true;
        }

        $ext = strtolower(pathinfo($this->original_name ?? $this->file_path, PATHINFO_EXTENSION));
        return $ext === 'pdf';
    }

    public function getPreviewUrlAttribute(): string
    {
        return route('katalog.preview', $this->id);
    }

    /**
     * Cari berkas fisik di disk untuk memverifikasi apakah file benar-benar ada atau hilang
     */
    public function getPhysicalPath(): ?string
    {
        $filename = basename($this->file_path);

        $candidates = array_unique(array_filter([
            public_path('assets/uploads/' . $filename),
            public_path('assets/uploads/' . $this->original_name),
            public_path('assets/uploads/' . $this->file_name),
            public_path('uploads/' . $filename),
            'C:/laragon/www/mahameru-ci4/public/assets/uploads/' . $filename,
        ]));

        foreach ($candidates as $file) {
            if (file_exists($file) && is_file($file) && filesize($file) > 0) {
                return $file;
            }
        }

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($this->file_path)) {
            $path = \Illuminate\Support\Facades\Storage::disk('local')->path($this->file_path);
            if (file_exists($path) && filesize($path) > 0) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Boolean penanda apakah file fisik lampiran tersedia di storage/server
     */
    public function getIsFileExistsAttribute(): bool
    {
        return $this->getPhysicalPath() !== null;
    }

    /**
     * Scope lampiran yang berstatus hilang / belum ada fisiknya
     */
    public function scopeMissing($query)
    {
        return $query->where('file_size', '<=', 0)->orWhereNull('file_size');
    }

    /**
     * Scope lampiran yang berstatus ada
     */
    public function scopeAvailable($query)
    {
        return $query->where('file_size', '>', 0);
    }
}
