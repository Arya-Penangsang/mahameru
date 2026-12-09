<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorDownload extends Model
{
    protected $fillable = [
        'visitor_id',
        'lampiran_id',
        'ip_address',
    ];

    public function lampiran(): BelongsTo
    {
        return $this->belongsTo(Lampiran::class, 'lampiran_id');
    }

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(Visitor::class, 'visitor_id');
    }
}
