<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VirtualTour extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'category',
        'kuula_link',
        'image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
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