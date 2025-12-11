<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'campus',
        'profile_picture',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Automatically hash the password when setting it.
     *
     * @param string $value
     * @return void
     */
    public function setPasswordAttribute($value)
    {
        // Only hash if the value is not empty and not already hashed
        if (!empty($value)) {
            // Check if the value is already hashed
            if (preg_match('/^\$2[ayb]\$[0-9]{2}\$[A-Za-z0-9\.\/]{53}$/', $value)) {
                $this->attributes['password'] = $value;
            } else {
                $this->attributes['password'] = Hash::make($value);
            }
        }
    }

    /**
     * Check if user is superadmin
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is admin or superadmin
     */
    public function isAdminOrSuperAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin', 'maddela_superadmin']);
    }

    /**
     * Check if user is Maddela superadmin
     */
    public function isMaddelaSuperAdmin(): bool
    {
        return $this->role === 'maddela_superadmin';
    }

    /**
     * Scope: Get users from Cabarroguis campus
     */
    public function scopeCabarroguis($query)
    {
        return $query->where('campus', 'Cabarroguis');
    }

    /**
     * Scope: Get users from Maddela campus
     */
    public function scopeMaddela($query)
    {
        return $query->where('campus', 'Maddela');
    }

    /**
     * Scope: Get admins from specific campus
     */
    public function scopeMaddelaAdmins($query)
    {
        return $query->where('campus', 'Maddela')->whereIn('role', ['maddela_admin', 'maddela_superadmin']);
    }

    /**
     * Scope: Get admins from Cabarroguis campus
     */
    public function scopeCabarroguisAdmins($query)
    {
        return $query->where('campus', 'Cabarroguis')->whereIn('role', ['admin', 'superadmin']);
    }
}