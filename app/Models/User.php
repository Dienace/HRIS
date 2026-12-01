<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'password', 'role', 'is_active', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLE_PERUSAHAAN = 'perusahaan';

    public const ROLE_ADMIN_HR = 'admin_hr';

    public const ROLE_KARYAWAN = 'karyawan';

    /**
     * @var array<int, string>
     */
    public const ROLES = [
        self::ROLE_PERUSAHAAN,
        self::ROLE_ADMIN_HR,
        self::ROLE_KARYAWAN,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Check whether the user holds one of the given roles.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Get the default dashboard route name for the user's role.
     */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_PERUSAHAAN => 'perusahaan.dashboard',
            self::ROLE_ADMIN_HR => 'hr.dashboard',
            default => 'karyawan.dashboard',
        };
    }

    /**
     * Get a human-readable label for the user's role.
     */
    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_PERUSAHAAN => 'Perusahaan',
            self::ROLE_ADMIN_HR => 'Admin HR',
            self::ROLE_KARYAWAN => 'Karyawan',
            default => ucfirst((string) $this->role),
        };
    }
}
