<?php

use App\Http\Controllers\Api\KnowledgeBaseApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/dashboard', [KnowledgeBaseApiController::class, 'dashboard']);
    Route::patch('/articles/{article}/feature', [KnowledgeBaseApiController::class, 'toggleFeature'])
        ->middleware('kb.manage');
});
