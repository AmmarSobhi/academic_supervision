<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'university_id' => 'required|string',
            'password'      => 'required|string',
        ]);

        if (Auth::attempt(['university_id' => $credentials['university_id'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->withErrors(['university_id' => 'بيانات الدخول غير صحيحة']);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'university_id' => 'required|string|unique:users,university_id',
            'email'         => 'required|email|unique:users,email',
            'major'         => 'required|string',
            'password'      => 'required|string|min:6|confirmed',
        ]);

        $user = \App\Models\User::create([
            'name'          => $data['name'],
            'university_id' => $data['university_id'],
            'email'         => $data['email'],
            'major'         => $data['major'],
            'password'      => bcrypt($data['password']),
        ]);

        Auth::login($user);
        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
