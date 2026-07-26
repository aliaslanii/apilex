<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Get current authenticated user profile & inspect received headers.
 */
Route::get('/user', function (Request $request) {
    return response()->json([
        'status' => 'success',
        'message' => 'Profile retrieved successfully',
        'user' => [
            'id' => 1,
            'name' => 'Ali Aslani',
            'email' => 'me@aliaslani.dev',
        ],
        'received_headers' => [
            'authorization' => $request->header('Authorization'),
            'user_agent' => $request->header('User-Agent'),
            'x_user_agent' => $request->header('X-User-Agent'),
        ],
    ]);
});

/**
 * Login endpoint to generate API token.
 */
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    return response()->json([
        'token_type' => 'Bearer',
        'access_token' => '1|test_sanctum_token_sample_1234567890',
        'user' => [
            'name' => 'Ali Aslani',
            'email' => $request->email,
        ],
    ]);
});

/**
 * Get list of sample items.
 */
Route::get('/items', function () {
    return response()->json([
        ['id' => 1, 'name' => 'Sample Item 1', 'price' => 19.99],
        ['id' => 2, 'name' => 'Sample Item 2', 'price' => 29.99],
    ]);
});
