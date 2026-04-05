<nav>
    <a href=" {{ url('/')}} ">Home</a>
    <a href=" {{ url('/about') }}">About</a>
    <a href=" {{ url('/profile') }}">Profiles</a>
    <a href=" {{ url('/login') }}">Login</a>
    <a href=" {{ url('/register') }}">Register</a>
    @auth
    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
        
    @endauth
</nav>