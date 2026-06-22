<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class QuestionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $questions = Question::with('domain', 'options')
            ->when($request->certification_id, fn($q) => $q->where('certification_id', $request->certification_id))
            ->when($request->domain_id, fn($q) => $q->where('domain_id', $request->domain_id))
            ->latest()
            ->paginate(50);

        return response()->json($questions);
    }

    public function store(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), [
            'certification_id' => 'required|exists:certifications,id',
            'domain_id'        => 'required|exists:domains,id',
            'question'         => 'required|string',
            'correct_answer'   => 'required|string',
            'explanation'      => 'nullable|string',
            'options'          => 'required|array|min:2|max:6',
            'options.*.option_text' => 'required|string',
        ]);

        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $question = Question::create([
                'certification_id' => $request->certification_id,
                'domain_id'        => $request->domain_id,
                'question'         => $request->question,
                'correct_answer'   => $request->correct_answer,
                'explanation'      => $request->explanation,
            ]);

            foreach ($request->options as $opt) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_text' => $opt['option_text'],
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to create question'], 500);
        }

        return response()->json(['message' => 'Question created', 'data' => $question->load('options')], 201);
    }

    public function bulkImport(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), [
            'questions'                       => 'required|array|min:1',
            'questions.*.certification_id'    => 'required|exists:certifications,id',
            'questions.*.domain_id'           => 'required|exists:domains,id',
            'questions.*.question'            => 'required|string',
            'questions.*.correct_answer'      => 'required|string',
            'questions.*.explanation'         => 'nullable|string',
            'questions.*.options'             => 'required|array|min:2|max:6',
            'questions.*.options.*.option_text' => 'required|string',
        ]);

        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }

        $created = 0;
        DB::beginTransaction();
        try {
            foreach ($request->questions as $qData) {
                $question = Question::create([
                    'certification_id' => $qData['certification_id'],
                    'domain_id'        => $qData['domain_id'],
                    'question'         => $qData['question'],
                    'correct_answer'   => $qData['correct_answer'],
                    'explanation'      => $qData['explanation'] ?? null,
                ]);

                foreach ($qData['options'] as $opt) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $opt['option_text'],
                    ]);
                }
                $created++;
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Import failed: ' . $e->getMessage()], 500);
        }

        return response()->json(['message' => "{$created} questions imported successfully"]);
    }

    public function destroy(int $id): JsonResponse
    {
        Question::findOrFail($id)->delete();
        return response()->json(['message' => 'Question deleted']);
    }
}
