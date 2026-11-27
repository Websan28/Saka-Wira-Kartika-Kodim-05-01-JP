<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Krida extends Model
{
    protected $fillable = [
        'slug', 'name', 'overview', 'sections_json', 'pdf_filename',
        'video_title', 'video_url', 'unlock_materi', 'unlock_pdf',
        'unlock_video', 'unlock_kuis'
    ];

    protected $casts = [
        'sections_json' => 'array',
        'unlock_materi' => 'boolean',
        'unlock_pdf' => 'boolean',
        'unlock_video' => 'boolean',
        'unlock_kuis' => 'boolean',
    ];

    public function skks(): HasMany
    {
        return $this->hasMany(KridaSkk::class)->orderBy('sort_order');
    }
}
