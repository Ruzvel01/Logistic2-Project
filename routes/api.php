<?php
use App\Http\Controllers\Api\DispatchApiController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json(['status' => 'ok', 'time' => now()]);
});

Route::get('/dispatch', [DispatchApiController::class, 'index']);
Route::post('/dispatch/{id}/accept', [DispatchApiController::class, 'accept']);
Route::post('/dispatch/{id}/decline', [DispatchApiController::class, 'decline']);