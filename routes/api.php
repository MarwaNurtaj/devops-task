<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'status' => 'ok',
        'hostname' => gethostname(),
        'time' => now()->toIso8601String(),
    ]);
});


Route::post('/data', function (Request $request) {

    $request->validate([
        'name' => 'required'
    ]);

    return response()->json([
        'message' => 'Data received',
        'data' => $request->all()
    ]);
});
