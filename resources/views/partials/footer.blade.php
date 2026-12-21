<footer class="footer container">
    <span>© {{ date('Y') }} Конференции.РФ</span>
    @guest
        <a href="{{ route('admin.login') }}">Вход для администратора</a>
    @endguest
</footer>
