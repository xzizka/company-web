<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbTestConversion extends Model
{
    protected $fillable = ['ab_test_id', 'ab_test_assignment_id', 'event_name', 'value'];

    protected function casts(): array
    {
        return ['value' => 'decimal:2'];
    }

    public function abTest()
    {
        return $this->belongsTo(AbTest::class);
    }

    public function assignment()
    {
        return $this->belongsTo(AbTestAssignment::class, 'ab_test_assignment_id');
    }
}
