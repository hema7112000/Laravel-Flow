<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'two_factor_secret',
        'two_factor_confirmed_at',
        'context_mode',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function getDashboardRoute(): string
    {
        if ($this->hasRole('super-admin')) {
            return 'admin.system-overview';
        }
        if ($this->hasRole('admin')) {
            return 'admin.ops-dashboard';
        }
        if ($this->hasRole('team-lead')) {
            return 'admin.team-management';
        }
        if ($this->hasRole('support-exec')) {
            return 'admin.ticket-queue';
        }
        return 'admin.dashboard';
    }

    public function isCareSeeker(): bool
    {
        return $this->context_mode === 'seeker';
    }

    public function isCareProvider(): bool
    {
        return $this->context_mode === 'provider';
    }

    public function requires2FA(): bool
    {
        return $this->hasAnyRole(['super-admin', 'admin']);
    }
}
