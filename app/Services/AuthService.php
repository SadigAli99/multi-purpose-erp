<?php

namespace App\Services;

use App\Exceptions\Auth\InvalidCredentialsException;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function login(array $data, $guard = 'web')
    {
        $credentials = ['email' => $data['email'], 'password' => $data['password']];
        $remember_me = isset($data['remember_me']) ? true : false;
        $authAttempt = Auth::guard($guard)->attempt($credentials, $remember_me);
        if (!$authAttempt) throw new InvalidCredentialsException();
    }

    public function update_profile(array $data)
    {
        auth()->user()->update($data);
    }

    public function logout($guard = 'web')
    {
        Auth::guard($guard)->logout();
        request()->session()->regenerateToken();
    }
}
