<?php

namespace App\Models\Maddela;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaddelaHomepageVirtualTour extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'maddela_homepage_virtual_tours';

    protected $fillable = [
        'kuula_link',
        'title',
        'description',
        'is_active',
    ];

    protected $casts = [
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
