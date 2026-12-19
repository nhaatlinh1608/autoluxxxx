<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'full_name',
        'username',
        'email',
        'phone',
        'password',
        'avatar',
        'provider',
        'provider_id',
        'address',
        'city',
        'is_active',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole(string|array $roles): bool
    {
        $roleNames = is_array($roles) ? $roles : func_get_args();
        return $this->roles->pluck('name')->intersect($roleNames)->isNotEmpty();
    }

    public function hasPermission(string $permission): bool
    {
        return $this->roles->flatMap->permissions->pluck('name')->contains($permission);
    }

    public function hasFullAdminAccess(): bool
    {
        return $this->hasRole(['SUPER_ADMIN', 'SHOWROOM_MANAGER']);
    }

    public function hasSalesAccess(): bool
    {
        return $this->hasFullAdminAccess() || $this->hasRole('SALES_CONSULTANT');
    }

    public function hasDeliveryAccess(): bool
    {
        return $this->hasFullAdminAccess() || $this->hasRole('SERVICE_STAFF');
    }

    public function adminLandingRouteName(): ?string
    {
        if ($this->hasFullAdminAccess()) {
            return 'admin.dashboard';
        }

        if ($this->hasRole('SALES_CONSULTANT')) {
            return 'admin.leads.index';
        }

        if ($this->hasRole('SERVICE_STAFF')) {
            return 'admin.deliveries.index';
        }

        return null;
    }

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function notifications()
    {
        return $this->hasMany(AppNotification::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->full_name ?: $this->username ?: $this->email;
    }
}
