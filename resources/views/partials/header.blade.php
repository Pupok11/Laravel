<header class="header container">
    <a class="brand" href="{{ route('home') }}">
        <img class="logo" src="{{ asset('img/logo.jpg') }}" alt="">
        Конференции.РФ
    </a>
    <nav class="navigation">
        <a href="{{ route('home') }}">Главная</a>
        @guest
            <a href="{{ route('login') }}">Войти</a>
            <a class="btn" href="{{ route('register') }}">Регистрация</a>
        @endguest
        @auth
            <a href="{{ route('profile') }}">Мои заявки</a>
            <a href="{{ route('booking') }}">Создать заявку</a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin') }}">Все заявки</a>
            @endif
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button class="exit">Выйти</button>
            </form>
        @endauth
    </nav>
</header>
