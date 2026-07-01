<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MailController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/inbox', [MailController::class, 'inbox']);
    Route::get('/sent', [MailController::class, 'sent']);
    Route::post('/send', [MailController::class, 'send']);
    Route::get('/mail/{id}', [MailController::class, 'show']);
    
});