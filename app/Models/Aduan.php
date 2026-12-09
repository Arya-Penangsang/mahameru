<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aduan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tiket',
        'nama',
        'email',
        'no_hp',
        'judul',
        'deskripsi',
        'status',
    ];

    public function timelines(): HasMany
    {
        return $this->hasMany(AduanTimeline::class, 'aduan_id')->orderBy('created_at', 'asc');
    }
}
