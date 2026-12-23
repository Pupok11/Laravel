@extends('layout')
@section('title','Вход')
@section('content')
<form method="post">
@csrf
@include('fields',['loginOnly'=>true])
<button>Войти</button>
<p>Ещё не зарегистрированы? <a href="/register">Регистрация</a></p>
</form>
@endsection
