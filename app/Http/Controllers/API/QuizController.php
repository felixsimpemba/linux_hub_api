<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuizInvitation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuizController extends Controller
{
    public function myQuizzes(): JsonResponse
    {
        $userId = auth()->id();

        $quizzes = Quiz::whereHas('invitations', fn($q) => $q->where('user_id', $userId))
            ->with([
                'certification',
                'attempts' => fn($q) => $q->where('user_id', $userId),
                'invitations' => fn($q) => $q->where('user_id', $userId),
            ])
            ->where('status', 'active')
            ->get()
            ->map(fn($quiz) => [
                'id'               => $quiz->id,
                'title'            => $quiz->title,
                'description'      => $quiz->description,
                'certification'    => $quiz->certification?->name,
                'question_count'   => $quiz->question_count,
                'duration_minutes' => $quiz->duration_minutes,
                'scheduled_at'     => $quiz->scheduled_at,
                'expires_at'       => $quiz->expires_at,
                'attempt'          => $quiz->attempts->first(),
                'can_attempt'      => $quiz->attempts->isEmpty(),
            ]);

        return response()->json(['data' => $quizzes]);
    }

    public function start(int $quizId): JsonResponse
    {
        $userId = auth()->id();
        $quiz   = Quiz::with('quizQuestions.question.options')->findOrFail($quizId);

        if ($quiz->status !== 'active') {
            return response()->json(['message' => 'Quiz is not active'], 422);
        }

        $invited = QuizInvitation::where('quiz_id', $quizId)
            ->where('user_id', $userId)
            ->exists();

        if (!$invited) {
            return response()->json(['message' => 'You are not invited to this quiz'], 403);
        }

        $existing = QuizAttempt::where('quiz_id', $quizId)->where('user_id', $userId)->first();
        if ($existing) {
            return response()->json(['message' => 'You have already attempted this quiz', 'attempt' => $existing], 422);
        }

        $attempt = QuizAttempt::create([
            'quiz_id'         => $quizId,
            'user_id'         => $userId,
            'status'          => 'in_progress',
            'total_questions' => $quiz->question_count,
            'started_at'      => now(),
        ]);

        $questions = $quiz->quizQuestions->map(fn($qq) => [
            'id'      => $qq->question->id,
            'text'    => $qq->question->question,
            'options' => $qq->question->options->map(fn($o) => ['id' => $o->id, 'text' => $o->option_text]),
            'order'   => $qq->order,
        ]);

        return response()->json([
            'attempt_id'       => $attempt->id,
            'duration_minutes' => $quiz->duration_minutes,
            'questions'        => $questions,
        ]);
    }

    public function answer(Request $request, int $attemptId): JsonResponse
    {
        $attempt = QuizAttempt::where('id', $attemptId)
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        $v = Validator::make($request->all(), [
            'question_id'     => 'required|exists:questions,id',
            'selected_answer' => 'required|string',
        ]);

        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $question  = \App\Models\Question::findOrFail($request->question_id);
        $isCorrect = trim($request->selected_answer) === trim($question->correct_answer);

        QuizAttemptAnswer::updateOrCreate(
            ['quiz_attempt_id' => $attemptId, 'question_id' => $request->question_id],
            ['selected_answer' => $request->selected_answer, 'is_correct' => $isCorrect]
        );

        return response()->json(['is_correct' => $isCorrect]);
    }

    public function finish(int $attemptId): JsonResponse
    {
        $attempt = QuizAttempt::with('answers.question.domain', 'quiz.quizQuestions')
            ->where('id', $attemptId)
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        $score  = $attempt->answers->where('is_correct', true)->count();
        $total  = $attempt->total_questions;
        $pct    = $total > 0 ? round(($score / $total) * 100) : 0;

        $domainBreakdown = [];
        foreach ($attempt->answers as $ans) {
            $domain = $ans->question->domain->name ?? 'Unknown';
            if (!isset($domainBreakdown[$domain])) {
                $domainBreakdown[$domain] = ['correct' => 0, 'total' => 0];
            }
            $domainBreakdown[$domain]['total']++;
            if ($ans->is_correct) $domainBreakdown[$domain]['correct']++;
        }

        $domainPct = array_map(
            fn($d) => $d['total'] > 0 ? round(($d['correct'] / $d['total']) * 100) : 0,
            $domainBreakdown
        );

        $attempt->update([
            'status'           => 'completed',
            'score'            => $score,
            'percentage'       => $pct,
            'domain_breakdown' => $domainPct,
            'finished_at'      => now(),
        ]);

        QuizInvitation::where('quiz_id', $attempt->quiz_id)
            ->where('user_id', auth()->id())
            ->update(['status' => 'completed']);

        return response()->json([
            'score'            => $score,
            'total_questions'  => $total,
            'percentage'       => $pct,
            'domain_breakdown' => $domainPct,
        ]);
    }
}
