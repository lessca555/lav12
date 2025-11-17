<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NewsController;
Route::group(['middleware' => ['auth']], function() {
    Route::apiResource('news', NewsController::class)->only(['store', 'update', 'destroy'])->middleware('throttle:strict-news');
});

Route::apiResource('news', NewsController::class)
    ->only(['index', 'show']);
