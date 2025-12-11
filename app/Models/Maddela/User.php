<?php

namespace App\Models\Maddela;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_picture',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Scope for Maddela admins
     */
    public function scopeMaddelaAdmins($query)
    {
        return $query->whereIn('role', ['maddela_admin', 'maddela_superadmin']);
    }

    /**
     * Scope for Maddela superadmin
     */
    public function scopeMaddelaSuperAdmin($query)
    {
        return $query->where('role', 'maddela_superadmin');
    }
}
