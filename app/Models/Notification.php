<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'category',
        'is_read',
        'url'
    ];

    protected $casts = [
        'is_read' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeStock($query)
    {
        return $query->where('category', 'stock');
    }

    public function scopeSales($query)
    {
        return $query->where('category', 'sales');
    }

    public function scopeSystem($query)
    {
        return $query->where('category', 'system');
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public static function createNotification($userId, $title, $message, $type = 'info', $category = 'system', $url = null)
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'category' => $category,
            'url' => $url
        ]);
    }
}
