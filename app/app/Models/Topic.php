<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    protected $fillable = [
        'title',
        'audience_level',
        'objective',
        'category',
        'service_pillars',
        'status',
    ];

    protected $casts = [
        'service_pillars' => 'array',
    ];

    public function drafts()
    {
        return $this->hasMany(Draft::class);
    }
}
