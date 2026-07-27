<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class LandingPage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'headline', 'subheadline', 'content', 'sections',
        'cta_text', 'cta_url', 'meta_title', 'meta_description', 'featured_image',
        'is_published', 'template', 'ab_test_config', 'views_count', 'conversions_count',
    ];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'ab_test_config' => 'array',
            'is_published' => 'boolean',
            'views_count' => 'integer',
            'conversions_count' => 'integer',
        ];
    }

    public static function boot(): void
    {
        parent::boot();
        static::creating(fn (LandingPage $page) => $page->slug ??= Str::slug($page->title));
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function recordView(): void
    {
        $this->increment('views_count');
    }

    public function recordConversion(): void
    {
        $this->increment('conversions_count');
    }

    public function getConversionRateAttribute(): float
    {
        if ($this->views_count === 0) return 0;
        return round(($this->conversions_count / $this->views_count) * 100, 2);
    }
}
