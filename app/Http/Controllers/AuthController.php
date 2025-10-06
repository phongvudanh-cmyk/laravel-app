<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLoginForm()
    {
        return view('common.auth.login');
    }

    public function showRegister()
    {
        return view('common.auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $result = $this->authService->login($credentials);

        if (!$result['success']) {
            return back()->withErrors([
                $result['field'] => $result['error']
            ])->withInput();
        }

        return redirect()->intended('/home');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'unique:users,email'],
            'address'      => ['required', 'string'],
            'phone_number' => ['required', 'string'],
            'password'     => ['required', 'string', 'min:6'],
        ]);

        $credentials = $request->all();
        $result = $this->authService->register($credentials);

        if(!$result['success']) {
            return back()->withErrors([
                $result['field'] => $result['error']
                ])->withInput();
            }
        return redirect('/home');
    }
}
