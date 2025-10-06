<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthService
{
    // Đăng nhập
    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return [
                'success' => false,
                'error' => 'Email không tồn tại trong hệ thống.',
                'field' => 'email'
            ];
        }

        if (!Auth::attempt($credentials)) {
            return [
                'success' => false,
                'error' => 'Mật khẩu không đúng.',
                'field' => 'password'
            ];
        }

        return ['success' => true];
    }

    // Đăng ký
    public function register(array $credentials): array
    {
        $user1 = User::where('name', $credentials['name'])->first();
        if ($user1) {
            return [
                'success' => false,
                'error' => 'Tên người dùng  đã tồn tại',
                'field' => 'name'
            ];
        }

        $user = User::where('email', $credentials['email'])->first();
        if ($user) {
            return [
                'success' => false,
                'error' => 'Email đã tồn tại',
                'field' => 'email'
            ];
        }

        $user = User::create([
            'name' => $credentials['name'],
            'email' => $credentials['email'],
            'password' => Hash::make($credentials['password']),
            'address' => $credentials['address'],
            'phone_number' => $credentials['phone_number'],
        ]);

        Auth::login($user);

        return ['success' => true];
    }
}
