<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PracticeSession extends Model
{
    protected $fillable = [
        'session_id', 'user_id', 'certification_id', 'mode',
        'question_count', 'duration_minutes', 'show_answers_immediately',
        'domains', 'status', 'score', 'domain_breakdown',
        'started_at', 'finished_at',
    ];

    protected $casts = [
        'domains' => 'array',
        'domain_breakdown' => 'array',
        'show_answers_immediately' => 'boolean',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function certification()
    {
        return $this->belongsTo(Certification::class);
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'user_answers', 'practice_session_id', 'question_id')
            ->withPivot('selected_answer', 'is_correct')
            ->withTimestamps();
    }

    public function userAnswers()
    {
        return $this->hasMany(UserAnswer::class);
    }
}
