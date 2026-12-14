<nav aria-label="Main navigation">
    <a href="{{ route('home') }}">Home</a>

    @auth
        | <a href="{{ route('students.index') }}">Students</a>
        | <a href="{{ route('courses.index') }}">Courses</a>
        | <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        |
        <form action="{{ route('logout') }}" method="POST" class="delete-form">
            @csrf
            <button type="submit">Log out</button>
        </form>
    @endauth

    @guest
        | <a href="{{ route('login') }}">Log in</a>
        | <a href="{{ route('register') }}">Register</a>
    @endguest
</nav>