<?php

namespace App\Models\Cabarroguis;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CabVirtualTour extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'kuula_link',
        'description',
        'is_active',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Scope for active tours
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for inactive tours
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
}
