<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CertificationController;
use App\Http\Controllers\API\PracticeController;
use App\Http\Controllers\API\QuizController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\Admin;
use Illuminate\Support\Facades\Route;

// Auth routes (public)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:api')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Certifications
    Route::get('/certifications', [CertificationController::class, 'index']);

    // User
    Route::post('/user/certification/select', [UserController::class, 'selectCertification']);
    Route::get('/user/progress', [UserController::class, 'progress']);

    // Practice sessions
    Route::post('/practice/start', [PracticeController::class, 'start']);
    Route::get('/practice/history', [PracticeController::class, 'history']);
    Route::get('/practice/{session_id}/questions', [PracticeController::class, 'getQuestions']);
    Route::post('/practice/{session_id}/answer', [PracticeController::class, 'submitAnswer']);
    Route::post('/practice/{session_id}/finish', [PracticeController::class, 'finish']);

    // User quiz routes
    Route::prefix('quizzes')->group(function () {
        Route::get('/my', [QuizController::class, 'myQuizzes']);
        Route::post('/{quizId}/start', [QuizController::class, 'start']);
        Route::post('/attempts/{attemptId}/answer', [QuizController::class, 'answer']);
        Route::post('/attempts/{attemptId}/finish', [QuizController::class, 'finish']);
    });

    // Admin routes
    Route::middleware('admin')->prefix('admin')->group(function () {
        // Users
        Route::get('/users', [Admin\UserController::class, 'index']);
        Route::post('/users/{id}/toggle-admin', [Admin\UserController::class, 'toggleAdmin']);

        // Questions
        Route::get('/questions', [Admin\QuestionController::class, 'index']);
        Route::post('/questions', [Admin\QuestionController::class, 'store']);
        Route::post('/questions/bulk-import', [Admin\QuestionController::class, 'bulkImport']);
        Route::delete('/questions/{id}', [Admin\QuestionController::class, 'destroy']);

        // Quizzes
        Route::get('/quizzes', [Admin\QuizController::class, 'index']);
        Route::post('/quizzes', [Admin\QuizController::class, 'store']);
        Route::get('/quizzes/{id}', [Admin\QuizController::class, 'show']);
        Route::put('/quizzes/{id}', [Admin\QuizController::class, 'update']);
        Route::delete('/quizzes/{id}', [Admin\QuizController::class, 'destroy']);
        Route::post('/quizzes/{id}/invite', [Admin\QuizController::class, 'invite']);
        Route::post('/quizzes/{id}/activate', [Admin\QuizController::class, 'activate']);
        Route::get('/quizzes/{id}/results', [Admin\QuizController::class, 'results']);
    });
});
