<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NpsScore extends Model
{
    protected $fillable = [
        'score', 'category', 'feedback', 'visitor_name', 'visitor_email',
        'session_id', 'source',
    ];

    protected function casts(): array
    {
        return ['score' => 'integer'];
    }

    public function scopePromoters($query)
    {
        return $query->where('score', '>=', 9);
    }

    public function scopePassives($query)
    {
        return $query->whereBetween('score', [7, 8]);
    }

    public function scopeDetractors($query)
    {
        return $query->where('score', '<=', 6);
    }

    public static function getNpsScore(): float
    {
        $total = static::count();
        if ($total === 0) return 0;

        $promoters = static::promoters()->count();
        $detractors = static::detractors()->count();

        return round((($promoters - $detractors) / $total) * 100, 1);
    }

    public static function getScoreDistribution(): array
    {
        return static::selectRaw('score, count(*) as count')
            ->groupBy('score')
            ->orderBy('score')
            ->pluck('count', 'score')
            ->toArray();
    }
}
