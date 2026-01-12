<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TriagenController;

Route::get('/', function () {
    return view('home');
});
Route::post('/triagens', [TriagenController::class, 'store']);

Route::get('/ping', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API a funcionar'
    ]);
});