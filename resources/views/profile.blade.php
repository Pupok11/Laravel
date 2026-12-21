@extends('layouts.app')
@section('title', 'Мои заявки')
@section('content')
<h1>Личный кабинет</h1>
<p>{{ auth()->user()->full_name }} · {{ auth()->user()->login }}</p>
<p>{{ auth()->user()->email }} · {{ auth()->user()->phone }}</p>
<a class="btn" href="{{ route('booking') }}">Создать заявку</a>
<h2>Мои заявки</h2>
@foreach ($errors->all() as $error)
    <p class="error">{{ $error }}</p>
@endforeach
<div class="list">
    @forelse ($bookings as $booking)
        <article class="ticket">
            @include('partials.booking')
            @if ($booking->status === 'Завершено' && !$booking->review)
                <form action="{{ route('review.store', $booking) }}" method="post">
                    @csrf
                    <label for="review-{{ $booking->id }}">Как прошло мероприятие?</label>
                    <textarea id="review-{{ $booking->id }}" name="content" maxlength="1000" required></textarea>
                    <button class="btn">Оставить отзыв</button>
                </form>
            @endif
        </article>
    @empty
        <p>Заявок пока нет. После отправки здесь появится статус.</p>
    @endforelse
</div>
@endsection
