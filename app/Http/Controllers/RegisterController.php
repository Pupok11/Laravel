<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string|alpha_num:ascii|min:6|max:255|unique:users,login',
            'full_name' => 'required|string|max:255|regex:/^[а-яА-ЯёЁ ]+$/u',
            'phone' => 'required|string|regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/',
            'email' => 'required|string|max:255|email|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'login.min' => 'Логин должен содержать минимум 6 символов.',
            'login.unique' => 'Такой логин уже занят.',
            'login.alpha_num' => 'Используйте только латинские буквы и цифры.',
            'full_name.regex' => '	ФИО должно содержать только русские буквы и пробелы.',
            'phone.regex' => '	Введите телефон в формате 8(XXX)XXX-XX-XX.',
            'email.unique' => 'Эта почта уже зарегистрирована.',
            'email.email' => 'Введите корректную электронную почту.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
        ]);

        User::create($validated);

        return redirect()->route('login')->with('success', 'Регистрация прошла успешно!');

    }
}
