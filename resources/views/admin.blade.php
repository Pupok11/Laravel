@extends('layouts.app')
@section('title', 'Панель администратора')
@section('content')
<h1>Все заявки</h1>
<form class="filter" action="{{ route('admin') }}" method="get">
    <label>ФИО или логин
        <input type="search" name="search" value="{{ request()->string('search') }}">
    </label>
    <label>Помещение
        <select name="room_id">
            <option value="">Все помещения</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected(request('room_id') == $room->id)>{{ $room->name }}</option>
            @endforeach
        </select>
    </label>
    <label>Статус
        <select name="status">
            <option value="">Все статусы</option>
            @foreach ($statuses as $status)
                <option @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn">Найти</button>
    <a href="{{ route('admin') }}">Сбросить</a>
</form>
@error('status') <p class="error">{{ $message }}</p> @enderror
<div class="list">
    @forelse ($bookings as $booking)
        <article class="ticket">
            @include('partials.booking')
            <p>{{ $booking->user->full_name }} · {{ $booking->user->login }}</p>
            <p>{{ $booking->user->phone }} · {{ $booking->user->email }}</p>
            <form method="post" action="{{ route('admin.update', $booking) }}">
                @csrf
                @method('PATCH')
                <label for="status-{{ $booking->id }}">Изменить статус</label>
                <select id="status-{{ $booking->id }}" name="status">
                    @foreach ($statuses as $status)
                        <option @selected($booking->status === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button class="btn">Сохранить</button>
            </form>
        </article>
    @empty
        <p>Заявок по этим условиям нет.</p>
    @endforelse
</div>
@endsection
