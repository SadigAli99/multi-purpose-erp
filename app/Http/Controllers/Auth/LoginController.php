<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ProfileRequest;
use App\Services\AuthService;

class LoginController extends Controller
{

    private $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request)
    {
        $this->authService->login($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Hesaba uğurla daxil oldunuz.',
            'redirect' => route('dashboard'),
        ]);
    }

    public function update_profile(ProfileRequest $request)
    {
        $data = $request->validated();
        $this->authService->update_profile($data);
        toastr('Profil məlumatları yeniləndi','success');
        return redirect()->back();
    }

    public function logout()
    {
        $this->authService->logout();
        return redirect()->route('login');
    }
}
