<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\PasswordController;
use App\Http\Middleware\EnsureActiveApplicant;
use App\Http\Resources\UserResource;
use App\Models\Material;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::middleware('web')->group(function (): void {
    Route::prefix('v1')->group(function (): void {
        Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
        Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
        Route::post('/auth/forgot-password', [PasswordController::class, 'forgot'])->middleware('throttle:3,1');
        Route::post('/auth/reset-password', [PasswordController::class, 'reset'])->middleware('throttle:6,1');
        Route::middleware('auth:sanctum')->group(function (): void {
            Route::get('/profile', fn (Request $request) => new UserResource($request->user()));
            Route::post('/auth/logout', [AuthController::class, 'logout']);
            Route::middleware(['verified', EnsureActiveApplicant::class])->group(function (): void {
                Route::get('/materials/{material}/preview', function (Material $material) {
                    Gate::authorize('view', $material);

                    return response()->file(Storage::disk('local')->path($material->path), ['Content-Type' => $material->mime_type, 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
                });
                Route::get('/enrollments/{enrollment}/lessons/{lesson}', [LearningController::class, 'show']);
                Route::get('/enrollments/{enrollment}/lessons/{lesson}/content', [LearningController::class, 'content']);
                Route::post('/enrollments/{enrollment}/lessons/{lesson}/sessions', [LearningController::class, 'start'])->middleware('throttle:30,1');
                Route::post('/enrollments/{enrollment}/lessons/{lesson}/sessions/{session}', [LearningController::class, 'event'])->middleware('throttle:120,1');
                Route::get('/enrollments', [EnrollmentController::class, 'index']);
                Route::get('/enrollments/{enrollment}', [EnrollmentController::class, 'show']);
            });
            Route::post('/auth/email/verification-notification', function (Request $request) {
                $request->user()->sendEmailVerificationNotification();

                return response()->json(['message' => 'Verification link sent.']);
            })->middleware('throttle:6,1');
        });
    });

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect(config('app.frontend_url').'/dashboard');
    })->middleware(['auth:sanctum', 'signed', 'throttle:6,1'])->name('verification.verify');

});
