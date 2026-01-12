<?php

use App\Http\Controllers\SignatureController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::post('/save-signature', [SignatureController::class, 'store']);

Route::get('/frontend/challenge-proxy', function () {
    $response = Http::withHeaders([
        'X-Real-IP' => request()->ip(),
        'Host' => 'localhost:8080',
    ])->get('http://localhost:8080/frontend/challenge');

    return $response->json();
});
