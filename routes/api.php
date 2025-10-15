<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TranslatorController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/data', [TranslatorController::class, 'translateAllContent']);
Route::post('/translate/{id}', [TranslatorController::class, 'translateSingle']);
