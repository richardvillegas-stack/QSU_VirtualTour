<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CabMapTourMaddela extends Model
{
    use HasFactory;

    protected $table = 'maddela_map_tours';

    protected $fillable = [
        'title',
        'description',
        'image',
        'position',
        'sort_order',
        'status',
        'campus',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
        'position' => 'array',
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
        return $query->where('status', true);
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
