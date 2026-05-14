<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'draft_id',
        'provider',
        'provider_job_id',
        'file_path',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function draft()
    {
        return $this->belongsTo(Draft::class);
    }
}
