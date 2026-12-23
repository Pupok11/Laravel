<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'min:6', 'max:30', 'regex:/^[A-Za-z0-9]+$/', 'unique:users'],
            'full_name' => ['required', 'string', 'max:255', 'regex:/^[А-Яа-яЁё][А-Яа-яЁё -]*$/u'],
            'phone' => ['required', 'regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/'],
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:72|confirmed',
        ];
    }
}
