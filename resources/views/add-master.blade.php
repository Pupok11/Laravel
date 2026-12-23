@extends('layout')
@section('title','Добавить мастера')
@section('content')
<form method="post" action="/admin/masters" class="max-w-xl">
@csrf
@include('fields')
@include('specialties')
<button>Добавить мастера</button>
</form>
@endsection
