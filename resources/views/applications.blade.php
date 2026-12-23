@extends('layout')
@section('title',auth()->user()->role==='admin'?'Все заявки':'Мои заявки')
@section('content')
<div class="stack">
@if(auth()->user()->role!=='client')
@include('filter')
@endif
@if(auth()->user()->role==='client')
<div><a class="button inline-block" href="/applications/create">Новая заявка</a></div>
@endif
@forelse($applications as $job)
<article>
<div class="row justify-between">
<small>№ {{ $job->id }} · {{ $job->starts_at->format('d.m.Y H:i') }}</small>
<b class="bg-amber-200 px-3 py-1">{{ $job->status->label() }}</b>
</div>
<h2>{{ $job->service->name }} · {{ $job->service->price }} ₽</h2>
<p>{{ $job->car->mark }} {{ $job->car->model }} · {{ $job->payment_method==='cash'?'Наличные':'СБП' }}</p>
<p>{{ $job->branch->name }} · {{ $job->branch->address }} · {{ $job->branch->phone }}</p>
<p>Мастер — {{ $job->master?->full_name ?? 'не назначен' }}</p>
@if($job->comment)<p>{{ $job->comment }}</p>@endif
@if(isset($masters))
@include('assign')
@endif
@if(auth()->user()->role!=='client')
<p>Клиент — {{ $job->user->full_name }} · {{ $job->user->phone }}</p>
@endif
@if(auth()->user()->role==='master' && in_array($job->status->value,['Assigned','InProgress']))
@php($start=$job->status->value==='Assigned')
<form class="mt-4" method="post" action="/master/applications/{{ $job->id }}/{{ $start?'start':'complete' }}">
@csrf
@method('PATCH')
<button>{{ $start?'Взять в работу':'Завершить' }}</button>
</form>
@endif
@if($job->review)
<p class="mt-4"><b>{{ $job->review->rating }} из 5</b> · {{ $job->review->text }}</p>
@endif
@can('review',$job)
<details class="mt-4">
<summary class="cursor-pointer font-bold">Оставить отзыв</summary>
<form method="post" action="/applications/{{ $job->id }}/review">
@csrf
<label>Оценка<select name="rating">
@foreach([5,4,3,2,1] as $score)<option>{{ $score }}</option>@endforeach
</select></label>
<label>Отзыв<textarea name="text" minlength="10" required>{{ old('text') }}</textarea></label>
<button>Отправить отзыв</button>
</form>
</details>
@endcan
</article>
@empty
<p>Заявок пока нет.</p>
@endforelse
</div>
@endsection
