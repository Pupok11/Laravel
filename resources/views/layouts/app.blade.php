<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · Конференции.РФ</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/site.js') }}" defer></script>
</head>
<body>
    @include('partials.header')
    <main class="container">
        @if (session('success'))
            <p class="success" role="status">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
    @include('partials.footer')
</body>
</html>
