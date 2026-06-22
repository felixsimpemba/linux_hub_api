<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Mail\QuizInvitationMail;
use App\Models\Quiz;
use App\Models\QuizInvitation;
use App\Models\QuizQuestion;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class QuizController extends Controller
{
    public function index(): JsonResponse
    {
        $quizzes = Quiz::with('certification', 'creator')
            ->withCount('invitations', 'attempts')
            ->latest()
            ->get();

        return response()->json(['data' => $quizzes]);
    }

    public function store(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), [
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'certification_id' => 'required|exists:certifications,id',
            'question_count'   => 'required|integer|min:1|max:100',
            'duration_minutes' => 'required|integer|min:1|max:180',
            'domains'          => 'nullable|array',
            'scheduled_at'     => 'nullable|date',
            'expires_at'       => 'nullable|date|after:scheduled_at',
            'question_ids'     => 'nullable|array',
            'question_ids.*'   => 'exists:questions,id',
        ]);

        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $quiz = Quiz::create([
            'created_by'       => auth()->id(),
            'certification_id' => $request->certification_id,
            'title'            => $request->title,
            'description'      => $request->description,
            'question_count'   => $request->question_count,
            'duration_minutes' => $request->duration_minutes,
            'domains'          => $request->domains,
            'status'           => 'draft',
            'scheduled_at'     => $request->scheduled_at,
            'expires_at'       => $request->expires_at,
        ]);

        if ($request->filled('question_ids')) {
            foreach ($request->question_ids as $order => $qid) {
                QuizQuestion::create([
                    'quiz_id'     => $quiz->id,
                    'question_id' => $qid,
                    'order'       => $order + 1,
                ]);
            }
        }

        return response()->json(['message' => 'Quiz created', 'data' => $quiz->load('quizQuestions')], 201);
    }

    public function show(int $id): JsonResponse
    {
        $quiz = Quiz::with(['certification', 'quizQuestions.question.options', 'invitations.user'])
            ->withCount('attempts')
            ->findOrFail($id);

        return response()->json(['data' => $quiz]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);

        $v = Validator::make($request->all(), [
            'title'            => 'sometimes|string|max:255',
            'description'      => 'nullable|string',
            'question_count'   => 'sometimes|integer|min:1|max:100',
            'duration_minutes' => 'sometimes|integer|min:1|max:180',
            'domains'          => 'nullable|array',
            'status'           => 'sometimes|in:draft,active,closed',
            'scheduled_at'     => 'nullable|date',
            'expires_at'       => 'nullable|date',
        ]);

        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $quiz->update($request->only([
            'title', 'description', 'question_count', 'duration_minutes',
            'domains', 'status', 'scheduled_at', 'expires_at',
        ]));

        return response()->json(['message' => 'Quiz updated', 'data' => $quiz]);
    }

    public function destroy(int $id): JsonResponse
    {
        Quiz::findOrFail($id)->delete();
        return response()->json(['message' => 'Quiz deleted']);
    }

    public function invite(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);

        $v = Validator::make($request->all(), [
            'user_ids'   => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
        ]);

        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $sent = 0;
        foreach ($request->user_ids as $userId) {
            $invitation = QuizInvitation::firstOrCreate(
                ['quiz_id' => $quiz->id, 'user_id' => $userId],
                ['status' => 'pending']
            );

            if (!$invitation->email_sent_at) {
                $user = User::find($userId);
                if ($user) {
                    Mail::to($user->email)->send(new QuizInvitationMail($quiz, $user));
                    $invitation->update(['email_sent_at' => now()]);
                    $sent++;
                }
            }
        }

        return response()->json([
            'message' => "Invitations sent to {$sent} user(s)",
        ]);
    }

    public function results(int $id): JsonResponse
    {
        $quiz = Quiz::with([
            'attempts.user',
            'attempts.answers.question',
        ])->findOrFail($id);

        $results = $quiz->attempts->map(fn($attempt) => [
            'user'             => ['id' => $attempt->user->id, 'name' => $attempt->user->name, 'email' => $attempt->user->email],
            'status'           => $attempt->status,
            'score'            => $attempt->score,
            'total_questions'  => $attempt->total_questions,
            'percentage'       => $attempt->percentage,
            'domain_breakdown' => $attempt->domain_breakdown,
            'started_at'       => $attempt->started_at,
            'finished_at'      => $attempt->finished_at,
        ]);

        return response()->json([
            'quiz'    => ['id' => $quiz->id, 'title' => $quiz->title],
            'results' => $results,
        ]);
    }

    public function activate(int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->update(['status' => 'active']);
        return response()->json(['message' => 'Quiz activated']);
    }
}
