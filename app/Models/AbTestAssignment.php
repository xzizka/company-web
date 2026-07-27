<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbTestAssignment extends Model
{
    protected $fillable = ['ab_test_id', 'session_id', 'variant_id'];

    protected function casts(): array
    {
        return ['variant_id' => 'integer'];
    }

    public function abTest()
    {
        return $this->belongsTo(AbTest::class);
    }

    public function conversions()
    {
        return $this->hasMany(AbTestConversion::class);
    }
}
