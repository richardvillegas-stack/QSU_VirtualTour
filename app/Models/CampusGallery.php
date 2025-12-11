<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampusGallery extends Model
{
    use HasFactory;

    protected $table = 'campus_gallery';

    protected $fillable = [
        'title',
        'description',
        'image',
        'campus',
    ];

    /**
     * Scope for Maddela campus
     */
    public function scopeMaddela($query)
    {
        return $query->where('campus', 'Maddela');
    }
}
