<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberSkkSubmission extends Model
{
    protected $fillable = ['user_id', 'krida_skk_id', 'status', 'verified_by', 'verified_at'];

    protected $casts = ['verified_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function skk(): BelongsTo
    {
        return $this->belongsTo(KridaSkk::class, 'krida_skk_id');
    }
}
