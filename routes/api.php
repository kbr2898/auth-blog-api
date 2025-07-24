<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Http\Controllers\PostController;

// 🔹 Register Route
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:6',
    ]);

    User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    return response()->json(['message' => 'User registered successfully'], 201);
});

// 🔒 Login Route
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['error' => 'Invalid credentials'], 401);
    }

    $user->api_token = Str::random(60);
    $user->save();

    return response()->json(['token' => $user->api_token]);
});

// 🔐 Protected Routes (Require Bearer Token)
Route::middleware('token.auth')->group(function () {

    // Blog post resource routes (index, store, show, update, destroy)
    Route::apiResource('posts', PostController::class);

    // Get current logged-in user info
    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    // Logout Route (invalidate token)
    Route::post('/logout', function (Request $request) {
        $user = $request->user();
        $user->api_token = null;
        $user->save();

        return response()->json(['message' => 'Logged out successfully']);
    });
});
