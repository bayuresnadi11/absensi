<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini kamu bisa daftar route API (biasanya dipakai untuk backend API).
| Route ini otomatis diberi prefix "/api".
|
*/

Route::get('/ping', function () {
    return response()->json(['message' => 'API is working']);
});
