<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAnswer extends Model
{
    protected $fillable = ['practice_session_id', 'question_id', 'selected_answer', 'is_correct'];

    protected $casts = ['is_correct' => 'boolean'];

    public function practiceSession()
    {
        return $this->belongsTo(PracticeSession::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
