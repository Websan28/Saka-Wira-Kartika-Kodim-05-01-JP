<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = ['actor_id', 'category', 'action_detail', 'ip_address'];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public static function record(?int $actorId, string $category, string $detail, ?string $ip = null): void
    {
        static::create([
            'actor_id' => $actorId,
            'category' => $category,
            'action_detail' => $detail,
            'ip_address' => $ip,
        ]);
    }
}

