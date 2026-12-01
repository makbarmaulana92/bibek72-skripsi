<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * Get payments handled by this cashier user.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'cashier_id');
    }

    /**
     * Get orders locked by this kitchen staff member.
     */
    public function orderLocks(): HasMany
    {
        return $this->hasMany(OrderLock::class, 'user_id');
    }

    /**
     * Check if user is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    /**
     * Check if user is a cashier.
     */
    public function isKasir(): bool
    {
        return $this->role === UserRole::Kasir;
    }

    /**
     * Check if user is a kitchen staff member.
     */
    public function isDapur(): bool
    {
        return $this->role === UserRole::Dapur;
    }

    /**
     * URL dashboard sesuai peran pengguna.
     *
     * Dipakai bersama oleh AuthController, route "/", dan middleware guest
     * supaya ketiganya tidak saling melempar ke halaman yang sama.
     */
    public function dashboardUrl(): string
    {
        $role = $this->role instanceof UserRole
            ? $this->role
            : UserRole::tryFrom((string) $this->role);

        return match ($role) {
            UserRole::Admin => route('admin.dashboard'),
            UserRole::Kasir => route('kasir.dashboard'),
            UserRole::Dapur => route('dapur.dashboard'),
            default => route('login'),
        };
    }
}
