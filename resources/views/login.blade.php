@extends('layouts.app')
@section('title', 'Вход')
@section('content')
<section class="panel">
    <h1>{{ isset($admin) ? 'Вход администратора' : 'Вход в аккаунт' }}</h1>
    <form action="{{ route('login.authenticate') }}" method="post">
        @csrf
        <label for="login">Логин</label>
        <input id="login" name="login" autocomplete="username" value="{{ old('login') }}" required>
        @error('login') <p class="error">{{ $message }}</p> @enderror
        <label for="password">Пароль</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
        <button class="exit" type="button" id="toggle">Показать пароль</button>
        @error('password') <p class="error">{{ $message }}</p> @enderror
        <button class="btn">Войти</button>
    </form>
    <p>Еще не зарегистрированы? <a href="{{ route('register') }}">Регистрация</a></p>
</section>
@endsection
