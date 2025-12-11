<?php

namespace App\Models\Maddela;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'maddela_feedbacks';

    protected $fillable = [
        'name',
        'email',
        'department_or_office',
        'subject',
        'message',
        'rating',
        'is_read',
        'campus'
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope for Maddela campus
     */
    public function scopeMaddela($query)
    {
        return $query->where('campus', 'Maddela');
    }

    /**
     * Mark feedback as read
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    /**
     * Scope for unread feedbacks
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for high rating feedbacks
     */
    public function scopeHighRating($query)
    {
        return $query->where('rating', '>=', 4);
    }

    /**
     * Scope for low rating feedbacks
     */
    public function scopeLowRating($query)
    {
        return $query->where('rating', '<=', 2);
    }
}
