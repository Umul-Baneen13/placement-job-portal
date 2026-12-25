<?php

use App\Http\Controllers\{CandidateProfileController, CompanyController, OpportunityController};
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('portal')->group(function () {
    Route::get('candidate-profile', [CandidateProfileController::class, 'show']);
    Route::put('candidate-profile', [CandidateProfileController::class, 'update']);
    Route::delete('candidate-profile', [CandidateProfileController::class, 'destroy']);
    Route::apiResource('companies', CompanyController::class);
    Route::apiResource('opportunities', OpportunityController::class);
});
