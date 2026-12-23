@extends('layout')
@section('title',auth()->user()->role==='admin'?'Все заявки':'Мои заявки')
@section('content')
<div class="stack">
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
</article>
@empty
<p>Заявок пока нет.</p>
@endforelse
</div>
@endsection
