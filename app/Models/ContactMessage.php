<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
       protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'status',
    ];
     protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
       public function getStatusBadgeAttribute()
    {
        $badges = [
            'unread' => 'badge bg-danger',
            'read' => 'badge bg-warning',
            'replied' => 'badge bg-success',
        ];

        return $badges[$this->status] ?? 'badge bg-secondary';
    }

    /**
     * Get the status text.
     */
    public function getStatusTextAttribute()
    {
        return ucfirst($this->status);
    }

    /**
     * Scope a query to only include unread messages.
     */
    public function scopeUnread($query)
    {
        return $query->where('status', 'unread');
    }

    /**
     * Scope a query to only include read messages.
     */
    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    /**
     * Scope a query to order by latest.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
