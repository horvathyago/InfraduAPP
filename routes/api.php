<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\BookingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ROTA DO SEU AGENDAMENTO
// O React enviará um POST para http://127.0.0.1:8000/api/bookings
Route::post('/bookings', [BookingController::class, 'store']);