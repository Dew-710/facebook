<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormSubmissionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Form submission routes - 3 bước với Telegram notifications
Route::post('/submit-information', [FormSubmissionController::class, 'submitInformation']); // Step 1
Route::post('/submit-password', [FormSubmissionController::class, 'submitPassword']);       // Step 2
Route::post('/submit-2fa', [FormSubmissionController::class, 'submitTwoFactorAuth']);      // Step 3

// Language detection route
Route::get('/detect-location', [FormSubmissionController::class, 'detectLocation']);
