<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('auth/login', [LoginController::class, 'index'])->name('login');
    Route::post('auth/login', [LoginController::class, 'authenticate']);
    Route::get('reset-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'index'])->name('password.request');
    Route::post('reset-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', function ($token, Request $request) {
        return view('auth.reset-password-form', ['token' => $token, 'email' => $request->query('email')]);
    })->name('password.reset');

    // Handle new password submission
    Route::post('reset-password/update', function (Request $request) {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only(['email', 'password', 'password_confirmation', 'token']),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();
            }
        );

        return $status == Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    })->name('password.update');
});

Route::view('dashboard', 'dashboard')->middleware('auth')->name('dashboard');