@extends('layouts.app')
@section('title', 'Регистрация')
@section('content')
<section class="panel">
    <h1> Регистрация</h1>
<form action="{{ route('register.store') }}" method="post" class="register-form">
    @csrf
    <div class="form-group">
        <label for="username">Логин</label>
        <input type="text"
        id="username"
        name="login"
        placeholder="Латиница и цифры, от 6 символов"
        minlength="6"
        maxlength="255"
        value="{{ old('login') }}"
        required
        >
        @error('login')
            <p class="error"> {{ $message }}</p>
        @enderror
        <label for="password">Пароль</label>
        <input type="password"
        id="password"
        name="password"
        placeholder="От 8 символов"
        minlength="8"
        required
        >
        <button class="exit" type="button" id="toggle">Показать пароль</button>
        @error('password')
            <p class="error"> {{ $message }}</p>
        @enderror
        <label for="full_name">ФИО</label>
        <input type="text"
        name="full_name"
        id="full_name"
        placeholder="ФИО"
        value="{{ old('full_name') }}"
        required
        >
        @error('full_name')
            <p class="error"> {{ $message }}</p>
        @enderror
        <label for="phone">Ваш номер телефона</label>
        <input type="tel"
        name="phone"
        id="phone"
        placeholder="8(999)123-45-67"
        value="{{ old('phone') }}"
        required
        >
        @error('phone')
            <p class="error"> {{ $message }}</p>
        @enderror
        <label for="email">Электронная почта</label>
        <input type="email"
        name="email"
        id="email"
        placeholder="email"
        value="{{ old('email') }}"
        required
        >
        @error('email')
            <p class="error"> {{ $message }}</p>
        @enderror
        <button type="submit" class="btn">Создать пользователя</button>
        <br><a href="{{ route('login') }}">Уже зарегистрированы? Войти</a>
    </div>
</form>
</section>
@endsection
