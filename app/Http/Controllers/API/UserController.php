<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Domain;
use App\Models\UserCertification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function selectCertification(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'certification_id' => 'required|exists:certifications,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = auth()->user();

        UserCertification::where('user_id', $user->id)->update(['is_active' => false]);

        UserCertification::updateOrCreate(
            ['user_id' => $user->id, 'certification_id' => $request->certification_id],
            ['is_active' => true]
        );

        $certification = Certification::find($request->certification_id);

        return response()->json([
            'message' => 'Certification selected successfully',
            'current_certification' => $certification->name,
        ]);
    }

    public function progress(): JsonResponse
    {
        $user = auth()->user();

        $sessions = $user->practiceSessions()
            ->where('status', 'finished')
            ->with('userAnswers.question.domain')
            ->get();

        if ($sessions->isEmpty()) {
            return response()->json([
                'overall_score' => 0,
                'domains' => [],
            ]);
        }

        $domainStats = [];

        foreach ($sessions as $session) {
            foreach ($session->userAnswers as $answer) {
                $domainName = $answer->question->domain->name;
                if (!isset($domainStats[$domainName])) {
                    $domainStats[$domainName] = ['correct' => 0, 'total' => 0];
                }
                $domainStats[$domainName]['total']++;
                if ($answer->is_correct) {
                    $domainStats[$domainName]['correct']++;
                }
            }
        }

        $domainScores = [];
        $totalCorrect = 0;
        $totalAnswered = 0;

        foreach ($domainStats as $domain => $stats) {
            $domainScores[$domain] = $stats['total'] > 0
                ? round(($stats['correct'] / $stats['total']) * 100)
                : 0;
            $totalCorrect += $stats['correct'];
            $totalAnswered += $stats['total'];
        }

        $overallScore = $totalAnswered > 0 ? round(($totalCorrect / $totalAnswered) * 100) : 0;

        return response()->json([
            'overall_score' => $overallScore,
            'domains' => $domainScores,
        ]);
    }
}
