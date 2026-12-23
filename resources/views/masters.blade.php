@extends('layout')
@section('title','Мастера')
@section('content')
<a class="button inline-block mb-5" href="/admin/masters/create">Добавить мастера</a>
<div class="stack">
@foreach($masters as $master)
<article class="stack">
<h2>{{ $master->full_name }} · {{ $master->is_active?'Активен':'Отключён' }}</h2>
<p>{{ $master->login }} · {{ $master->phone }} · {{ $master->email }}</p>
<form action="/admin/masters/{{ $master->id }}/services" method="post">
@csrf
@method('PATCH')
@include('specialties')
<button>Сохранить специализации</button>
</form>
<form action="/admin/masters/{{ $master->id }}/toggle" method="post">
@csrf
@method('PATCH')
<button class="secondary">{{ $master->is_active?'Деактивировать':'Активировать' }}</button>
</form>
</article>
@endforeach
</div>
@endsection
