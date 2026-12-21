@extends('layouts.app')
@section('title', 'Личный кабинет')
@section('content')
<section class="panel">
    <h1>Личный кабинет</h1>
    <h2>{{ auth()->user()->full_name }}</h2>
    <p>Логин — {{ auth()->user()->login }}</p>
    <p>{{ auth()->user()->email }}</p>
    <p>{{ auth()->user()->phone }}</p>
    <a class="btn" href="{{ route('booking') }}">Создать заявку</a>
</section>
@endsection
