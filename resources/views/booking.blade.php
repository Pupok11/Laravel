@extends('layouts.app')
@section('title', 'Создание заявки')
@section('content')
<section class="panel">
    <h1>Создание заявки</h1>
    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach
    <form action="{{ route('booking.store') }}" method="post" class="booking-form">
        @csrf
        <div class="form-group">
            <label for="room_id">Помещение</label>
            <select name="room_id" id="room_id" required>
                <option value="">Выберите помещение</option>
                @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected(old("room_id") == $room->id)>
                    {{ $room->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="conference_date">
                Дата начала конференции
            </label>
            <input type="date" min="{{ today()->toDateString() }}" value="{{ old('conference_date') }}"
            name="conference_date"
            id="conference_date"
            required
            >
        </div>
        <div class="form-group">
            <label for="payment_method">Способ оплаты</label>
            <select name="payment_method" id="payment_method" required>
                    <option value="">Выберите способ оплаты</option>
                    <option value="cash" @selected(old("payment_method") === "cash")>При очном посещении</option>
                    <option value="sbp" @selected(old("payment_method") === "sbp")>Перевод по СБП</option>
            </select>
        </div>
        <button type="submit" class="btn">
            Отправить заявку
        </button>
    </form>
</section>
@endsection
