@extends('layout')
@section('title','Новая заявка')
@section('content')
<form method="post" action="/applications" class="max-w-2xl">
@csrf
<label>Филиал
<select name="branch_id" required>
@foreach($branches as $branch)
<option value="{{ $branch->id }}" @selected(old('branch_id')==$branch->id)>{{ $branch->name }} · {{ $branch->address }}</option>
@endforeach
</select></label>
<label>Услуга
<select name="service_id" required>
@foreach($services as $service)
<option value="{{ $service->id }}" @selected(old('service_id')==$service->id)>{{ $service->name }} · {{ $service->price }} ₽ · {{ $service->duration_minutes }} мин</option>
@endforeach
</select></label>
<div class="gridform">
<label>Марка<input name="mark" value="{{ old('mark') }}" required></label>
<label>Модель<input name="model" value="{{ old('model') }}" required></label>
<label>Дата и время<input name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" required></label>
<label>Оплата<select name="payment_method">
<option value="cash">Наличные</option>
<option value="sbp" @selected(old('payment_method')==='sbp')>СБП</option>
</select></label>
</div>
<button>Записаться</button>
<a href="/applications">К моим заявкам</a>
</form>
@endsection
