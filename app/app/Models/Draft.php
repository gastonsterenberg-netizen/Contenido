<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Draft extends Model
{
    protected $fillable = [
        'topic_id',
        'format',
        'brief_json',
        'caption',
        'hashtags',
        'cta',
        'alt_text',
        'status',
        'scheduled_at',
        'metrics',
    ];

    protected $casts = [
        'brief_json' => 'array',
        'scheduled_at' => 'datetime',
        'metrics' => 'array',
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
