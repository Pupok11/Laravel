@extends('layout')
@section('title','Регистрация')
@section('content')
<form method="post">
@csrf
@include('fields')
<button>Зарегистрироваться</button>
<p>Уже зарегистрированы? <a href="/login">Войти</a></p>
</form>
@endsection
