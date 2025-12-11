<?php

namespace App\Models\Cabarroguis;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CabMapTour extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'kuula_link',
        'image_path'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the full URL for the drone shot image
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image_path) {
            return null;
        }

        return asset('storage/' . $this->image_path);
    }

    /**
     * Get formatted Kuula embed code
     */
    public function getKuulaEmbedCodeAttribute()
    {
        if (!$this->kuula_link) return null;

        // Extract Kuula post ID from URL (handles both /POSTID and /share/POSTID formats)
        preg_match('/kuula\.co\/(?:share\/)?([a-zA-Z0-9\-]+)/', $this->kuula_link, $matches);
        $postId = $matches[1] ?? null;

        if ($postId) {
            // Parse the original URL to preserve additional parameters like zoom
            $parsedUrl = parse_url($this->kuula_link);
            $queryParams = [];
            if (isset($parsedUrl['query'])) {
                parse_str($parsedUrl['query'], $queryParams);
            }

            // Default parameters
            $defaultParams = [
                'logo' => '1',
                'info' => '1',
                'fs' => '1',
                'vr' => '0',
                'sd' => '1',
                'thumbs' => '1',
                'zoom' => '1'
            ];

            // Merge with existing parameters, preserving zoom and other custom params
            $finalParams = array_merge($defaultParams, $queryParams);

            // Build query string
            $queryString = http_build_query($finalParams);

            return "https://kuula.co/share/{$postId}?{$queryString}";
        }

        return $this->kuula_link;
    }

    /**
     * Check if Kuula link is valid
     */
    public function getIsValidKuulaLinkAttribute()
    {
        return $this->kuula_link && str_starts_with($this->kuula_link, 'https://kuula.co');
    }

    /**
     * Check if drone shot image exists
     */
    public function getHasDroneShotAttribute()
    {
        return $this->image_path && Storage::disk('public')->exists($this->image_path);
    }
}
