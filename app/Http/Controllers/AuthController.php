<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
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
        $request->validate([
            'email'=> ['required', 'email'],
            'password'=> ['required'],
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return redirect()->back()->with('error','');
        }
        $user->password = bcrypt($request->password);
        if($request->password != $user->password) {
            return redirect()->back()->with('error','');
        }
        return redirect('daskboard');
        
    }
    public function register(Request $request )
    {
        $request->validate([

        ]);
    }
}
