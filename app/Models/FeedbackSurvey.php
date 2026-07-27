<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeedbackSurvey extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'description', 'questions', 'type', 'target_model',
        'target_id', 'is_active', 'responses_count', 'starts_at', 'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'questions' => 'array',
            'is_active' => 'boolean',
            'responses_count' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function responses()
    {
        return $this->hasMany(FeedbackResponse::class);
    }

    public function getAverageScoreAttribute(): ?float
    {
        $avg = $this->responses()->avg('score');
        return $avg ? round($avg, 2) : null;
    }

    public function getScoreDistributionAttribute(): array
    {
        return $this->responses()
            ->selectRaw('score, count(*) as count')
            ->groupBy('score')
            ->pluck('count', 'score')
            ->toArray();
    }
}
