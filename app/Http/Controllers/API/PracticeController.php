<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\PracticeSession;
use App\Models\Question;
use App\Models\UserAnswer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PracticeController extends Controller
{
    public function start(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'certification_id' => 'required|exists:certifications,id',
            'mode' => 'required|in:practice,exam',
            'question_count' => 'required|integer|min:1|max:100',
            'duration_minutes' => 'nullable|integer|min:1',
            'domains' => 'nullable|array',
            'domains.*' => 'string',
            'show_answers_immediately' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = auth()->user();

        $session = PracticeSession::create([
            'session_id' => Str::uuid(),
            'user_id' => $user->id,
            'certification_id' => $request->certification_id,
            'mode' => $request->mode,
            'question_count' => $request->question_count,
            'duration_minutes' => $request->duration_minutes,
            'show_answers_immediately' => $request->boolean('show_answers_immediately'),
            'domains' => $request->domains,
            'status' => 'active',
            'started_at' => now(),
        ]);

        return response()->json([
            'session_id' => $session->session_id,
            'message' => 'Practice session started',
            'config' => [
                'mode' => $session->mode,
                'question_count' => $session->question_count,
                'duration_minutes' => $session->duration_minutes,
                'show_answers_immediately' => $session->show_answers_immediately,
            ],
        ], 201);
    }

    public function getQuestions(string $sessionId): JsonResponse
    {
        $session = $this->findActiveSession($sessionId);

        if (!$session) {
            return response()->json(['message' => 'Session not found'], 404);
        }

        $query = Question::with(['options', 'domain'])
            ->where('certification_id', $session->certification_id);

        if (!empty($session->domains)) {
            $domainIds = Domain::whereIn('name', $session->domains)
                ->where('certification_id', $session->certification_id)
                ->pluck('id');
            $query->whereIn('domain_id', $domainIds);
        }

        $questions = $query->inRandomOrder()
            ->limit($session->question_count)
            ->get();

        $formatted = $questions->map(fn($q) => [
            'id' => $q->id,
            'question' => $q->question,
            'options' => $q->options->pluck('option_text'),
            'domain' => $q->domain->name,
        ]);

        return response()->json([
            'session_id' => $session->session_id,
            'questions' => $formatted,
        ]);
    }

    public function submitAnswer(Request $request, string $sessionId): JsonResponse
    {
        $session = $this->findActiveSession($sessionId);

        if (!$session) {
            return response()->json(['message' => 'Session not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'question_id' => 'required|exists:questions,id',
            'selected_answer' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $question = Question::with('options')->findOrFail($request->question_id);
        $isCorrect = strtolower(trim($request->selected_answer)) === strtolower(trim($question->correct_answer));

        UserAnswer::updateOrCreate(
            [
                'practice_session_id' => $session->id,
                'question_id' => $request->question_id,
            ],
            [
                'selected_answer' => $request->selected_answer,
                'is_correct' => $isCorrect,
            ]
        );

        if ($session->show_answers_immediately) {
            return response()->json([
                'correct' => $isCorrect,
                'correct_answer' => $question->correct_answer,
                'explanation' => $question->explanation,
            ]);
        }

        return response()->json(['message' => 'Answer submitted successfully']);
    }

    public function finish(string $sessionId): JsonResponse
    {
        $session = $this->findActiveSession($sessionId);

        if (!$session) {
            return response()->json(['message' => 'Session not found'], 404);
        }

        $answers = UserAnswer::where('practice_session_id', $session->id)
            ->with('question.domain')
            ->get();

        $totalQuestions = $answers->count();
        $correctCount = $answers->where('is_correct', true)->count();
        $percentage = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;

        $domainBreakdown = [];
        foreach ($answers->groupBy(fn($a) => $a->question->domain->name) as $domain => $domainAnswers) {
            $domainTotal = $domainAnswers->count();
            $domainCorrect = $domainAnswers->where('is_correct', true)->count();
            $domainBreakdown[$domain] = $domainTotal > 0
                ? round(($domainCorrect / $domainTotal) * 100)
                : 0;
        }

        $session->update([
            'status' => 'finished',
            'score' => $correctCount,
            'domain_breakdown' => $domainBreakdown,
            'finished_at' => now(),
        ]);

        return response()->json([
            'session_id' => $session->session_id,
            'score' => $correctCount,
            'total_questions' => $totalQuestions,
            'percentage' => $percentage,
            'domain_breakdown' => $domainBreakdown,
        ]);
    }

    public function history(): JsonResponse
    {
        $user = auth()->user();

        $sessions = PracticeSession::where('user_id', $user->id)
            ->where('status', 'finished')
            ->orderByDesc('finished_at')
            ->get(['session_id', 'finished_at', 'score', 'question_count', 'mode'])
            ->map(fn($s) => [
                'session_id' => $s->session_id,
                'date' => $s->finished_at?->toDateString(),
                'score' => $s->question_count > 0
                    ? round(($s->score / $s->question_count) * 100)
                    : 0,
                'mode' => $s->mode,
            ]);

        return response()->json(['sessions' => $sessions]);
    }

    private function findActiveSession(string $sessionId): ?PracticeSession
    {
        return PracticeSession::where('session_id', $sessionId)
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();
    }
}
