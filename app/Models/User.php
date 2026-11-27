<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nta', 'name', 'username', 'password', 'role', 'krida_id',
        'school', 'golongan', 'whatsapp', 'angkatan', 'status', 'must_change_password'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'must_change_password' => 'boolean',
    ];

    public function krida(): BelongsTo
    {
        return $this->belongsTo(Krida::class);
    }

    public function kasPayments(): HasMany
    {
        return $this->hasMany(KasPayment::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function skkSubmissions(): HasMany
    {
        return $this->hasMany(MemberSkkSubmission::class);
    }

    public function isCoreAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'ketua', 'sekretaris'], true);
    }

    public function canManageKrida(int $kridaId): bool
    {
        if (in_array($this->role, ['super_admin', 'ketua'], true)) {
            return true;
        }
        return $this->role === 'pj_krida' && (int) $this->krida_id === $kridaId;
    }
}
