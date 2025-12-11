<?php

namespace App\Models\Maddela;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminLog extends Model
{
    use HasFactory;

    protected $table = 'maddela_admin_logs';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'role',
        'action',
        'login_time',
        'logout_time',
        'time',
        'session_id',
    ];

    protected $casts = [
        'login_time' => 'datetime',
        'logout_time' => 'datetime',
        'time' => 'datetime',
    ];

    /**
     * Scope for Maddela campus admins
     */
    public function scopeMaddelaAdmins($query)
    {
        return $query->where('role', 'maddela_admin');
    }
}
