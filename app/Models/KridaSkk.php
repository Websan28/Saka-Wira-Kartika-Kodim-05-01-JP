<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KridaSkk extends Model
{
    protected $fillable = ['krida_id', 'title', 'sort_order'];

    public function krida(): BelongsTo
    {
        return $this->belongsTo(Krida::class);
    }
}
