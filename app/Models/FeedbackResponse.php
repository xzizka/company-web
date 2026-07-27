<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedbackResponse extends Model
{
    protected $fillable = [
        'feedback_survey_id', 'session_id', 'visitor_name', 'visitor_email',
        'answers', 'score', 'comment',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'score' => 'integer',
        ];
    }

    public function survey()
    {
        return $this->belongsTo(FeedbackSurvey::class, 'feedback_survey_id');
    }
}
