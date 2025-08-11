<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::post('/login', function () {
  $validated = request()->validate([
    'email' => 'required|email',
    'password' => 'required'
  ]);

  if (Auth::attempt([
    'email' => $validated['email'],
    'password' => $validated['password'],
  ])) {
    return response()->json([
      'name' => Auth::user()->name
    ], 200);
  }

  return response()->json([
    'message' => '❌ Email or password incorrect'
  ], 401);
});
