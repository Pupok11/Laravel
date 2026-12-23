<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') — АвтоМастер.РФ</title>
@vite('resources/css/app.css')
</head>
<body>
<header><nav>
<a href="/" class="brand">АвтоМастер.РФ</a>
@auth
@if(auth()->user()->role==='admin')
<a href="/admin/applications">Заявки</a>
<a href="/admin/masters">Мастера</a>
<a href="/admin/catalog">Справочники</a>
@endif
<span>{{ auth()->user()->login }}</span>
<form action="/logout" method="post">@csrf<button class="secondary">Выйти</button></form>
@endauth
</nav></header>
<main>
@guest
<div class="auth">
<div class="poster">
<strong>Запись<br>в автосервис</strong>
<img src="/coupe.svg" alt="">
<small>АвтоМастер.РФ &nbsp; / &nbsp; Сеть автосервисов</small>
</div>
<div class="sheet">
@endguest
@auth
@foreach($errors->all() as $message)
<p class="error" role="alert">{{ $message }}</p>
@endforeach
@if(session('success'))<p role="status">{{ session('success') }}</p>@endif
@endauth
<h1>@yield('title')</h1>
@yield('content')
@guest
</div></div>
@endguest
</main>
</body>
</html>
