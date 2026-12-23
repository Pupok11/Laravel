@extends('layout')
@section('title','Справочники')
@section('content')
@foreach(['branches'=>['Филиалы',$branches],'services'=>['Услуги',$services]] as $type=>[$title,$items])
<h2>{{ $title }}</h2>
<div class="stack">
@foreach([...$items,null] as $item)
<article>
<form class="gridform" method="post" action="/admin/catalog/{{ $type }}{{ $item?'/'.$item->id:'' }}">
@csrf
<label>Название<input name="name" value="{{ $item?->name }}" required></label>
@if($type==='branches')
<label>Адрес<input name="address" value="{{ $item?->address }}" required></label>
<label>Телефон<input name="phone" value="{{ $item?->phone }}" placeholder="8(999)123-45-67"></label>
@else
<label>Цена, ₽<input type="number" step="0.01" min="0" name="price" value="{{ $item?->price }}" required></label>
<label>Минуты<input type="number" min="0" name="duration_minutes" value="{{ $item?->duration_minutes }}" required></label>
@endif
<button>{{ $item?'Сохранить':'Добавить' }}</button>
</form>
@if($item)
<form class="mt-3 justify-start" method="post" action="/admin/catalog/{{ $type }}/{{ $item->id }}">
@csrf
@method('DELETE')
<button class="secondary">Удалить</button>
</form>
@endif
</article>
@endforeach
</div>
@endforeach
@endsection
