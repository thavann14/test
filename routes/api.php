<?php

use App\Http\Controllers\ItemController;
use App\Http\Middleware\EnsureTokenIsValid;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\ValidateAccount;
use Illuminate\Contracts\View\View;

Route::get('/hello', function () {
    return response()->json(['message' => 'Hello from Laravel API!']);
});


Route::middleware([EnsureTokenIsValid::class, ValidateAccount::class, ])->group(function () {
    Route::get('/items', [ItemController::class, 'index']);
    Route::post('/items', [ItemController::class, 'store']);
    Route::delete('/items/{id}', [ItemController::class, 'destroy']);
    Route::put('/items/{id}', [ItemController::class, 'update']);
});
// Route::get('/storages', [ItemController::class, 'getStorages']);
