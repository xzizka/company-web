<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageView extends Model
{
    protected $fillable = [
        'url',
        'page_title',
        'ip_address',
        'user_agent',
        'referrer',
        'session_id',
        'user_id',
        'country_code',
        'device_type',
        'is_unique',
    ];

    protected $casts = [
        'is_unique' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForPage($query, string $url)
    {
        return $query->where('url', $url);
    }

    public function scopeForPeriod($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeUnique($query)
    {
        return $query->where('is_unique', true);
    }
}
