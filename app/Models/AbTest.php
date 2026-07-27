<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class AbTest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'variants', 'status',
        'traffic_percentage', 'winner_variant_id', 'started_at', 'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'variants' => 'array',
            'traffic_percentage' => 'integer',
            'winner_variant_id' => 'integer',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public static function boot(): void
    {
        parent::boot();
        static::creating(fn (AbTest $test) => $test->slug ??= Str::slug($test->name));
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function assignments()
    {
        return $this->hasMany(AbTestAssignment::class);
    }

    public function conversions()
    {
        return $this->hasMany(AbTestConversion::class);
    }

    public function assignVariant(string $sessionId): int
    {
        $existing = $this->assignments()->where('session_id', $sessionId)->first();
        if ($existing) {
            return $existing->variant_id;
        }

        $variantId = $this->pickVariant();
        $this->assignments()->create([
            'session_id' => $sessionId,
            'variant_id' => $variantId,
        ]);

        return $variantId;
    }

    protected function pickVariant(): int
    {
        $variants = $this->variants ?? [];
        if (empty($variants)) {
            return 0;
        }

        if (rand(1, 100) > $this->traffic_percentage) {
            return 0;
        }

        return array_rand($variants);
    }

    public function getVariantData(int $variantId): ?array
    {
        return $this->variants[$variantId] ?? null;
    }

    public function recordConversion(string $sessionId, string $eventName, ?float $value = null): void
    {
        $assignment = $this->assignments()->where('session_id', $sessionId)->first();
        if (! $assignment) {
            return;
        }

        $this->conversions()->create([
            'ab_test_assignment_id' => $assignment->id,
            'event_name' => $eventName,
            'value' => $value,
        ]);
    }

    public function getConversionRateAttribute(): float
    {
        $total = $this->assignments()->count();
        if ($total === 0) return 0;

        return round(($this->conversions()->count() / $total) * 100, 2);
    }
}
