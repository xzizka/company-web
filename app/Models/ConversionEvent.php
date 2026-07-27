<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversionEvent extends Model
{
    protected $fillable = [
        'event_name', 'event_category', 'target_model', 'target_id',
        'value', 'currency', 'session_id', 'visitor_id', 'referrer',
        'utm_source', 'utm_medium', 'utm_campaign', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function target()
    {
        return $this->morphTo();
    }

    public function scopeByName($query, string $name)
    {
        return $query->where('event_name', $name);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('event_category', $category);
    }

    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    public static function getTotalValue(?string $category = null): float
    {
        $query = static::whereNotNull('value');
        if ($category) {
            $query->where('event_category', $category);
        }
        return (float) $query->sum('value');
    }

    public static function getConversionStats(int $days = 30): array
    {
        $from = now()->subDays($days);
        $events = static::where('created_at', '>=', $from)
            ->selectRaw('event_name, count(*) as count, sum(value) as total_value')
            ->groupBy('event_name')
            ->get();

        return $events->toArray();
    }
}
