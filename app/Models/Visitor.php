<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visitor extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'alamat',
        'tujuan',
        'ip_address',
        'user_agent',
    ];

    public function arsips(): BelongsToMany
    {
        return $this->belongsToMany(Arsip::class, 'visitor_arsips')->withTimestamps();
    }
}
