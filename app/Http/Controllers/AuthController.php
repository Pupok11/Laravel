<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        Auth::login(User::create($request->validated() + ['role' => 'client']));
        $request->session()->regenerate();

        return redirect('/applications');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['login' => 'required|string', 'password' => 'required|string']);
        if (! Auth::attempt($data + ['is_active' => true])) {
            return back()->withInput($request->only('login'))->withErrors(['login' => 'Неверный логин или пароль либо доступ отключён.']);
        }
        $request->session()->regenerate();

        return redirect($request->user()->home());
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
