<?php

namespace App\Models\Maddela;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VirtualTour extends Model
{
    use HasFactory;

    protected $table = 'maddela_virtual_tours';

    protected $fillable = [
        'title',
        'description',
        'image',
        'kuula_link',
        'category',
        'sort_order',
        'status',
        'is_active',
        'campus',
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for Maddela campus
     */
    public function scopeMaddela($query)
    {
        return $query->where('campus', 'Maddela');
    }

    /**
     * Scope for active tours
     */
    public function scopeActive($query)
    {
        // Support both 'status' and 'is_active' columns for compatibility
        return $query->where(function($q) {
            $q->where('status', true)->orWhere('is_active', true);
        });
    }

    /**
     * Scope for specific category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope for search
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
    }
}
