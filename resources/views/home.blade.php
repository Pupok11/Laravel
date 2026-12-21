@extends('layouts.app')
@section('title', 'Бронирование помещений')
@section('content')
<section class="hero">
    <h1>Пространство для<br>вашей <em>конференции</em></h1>
    <div>
        <p>Выберите зал и дату. Решение администратора появится в личном кабинете.</p>
        @guest
            <a class="btn" href="{{ route('register') }}">Зарегистрироваться</a>
        @else
            <a class="btn" href="{{ route('booking') }}">Создать заявку</a>
        @endguest
    </div>
</section>
<section>
    <h2>Наши помещения</h2>
    <div class="room-container-grid">
        <article class="room-card">
            <img src="{{ asset('img/hall.svg') }}" alt="Ряды столов перед кафедрой">
            <h3>Аудитория</h3>
            <p>Для лекций, докладов и секций с одним выступающим.</p>
        </article>
        <article class="room-card">
            <img src="{{ asset('img/team.svg') }}" alt="Рабочие столы для небольших групп">
            <h3>Коворкинг</h3>
            <p>Для практикумов и обсуждения проектов в командах.</p>
        </article>
        <article class="room-card">
            <img src="{{ asset('img/cinema.svg') }}" alt="Ряды кресел напротив экрана">
            <h3>Кинозал</h3>
            <p>Для показов, видеопрезентаций и общих встреч.</p>
        </article>
    </div>
</section>
<section class="benefits">
    <h2>Преимущества</h2>
    <ul><li>Заявка онлайн</li><li>Оплата при посещении или по СБП</li><li>История заявок и отзывы</li></ul>
</section>
@endsection
