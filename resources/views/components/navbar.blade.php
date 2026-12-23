<nav class="bg-white shadow p-4 flex gap-4 items-center">
    <a href="/">Home</a>
    @guest
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
    @endguest
    @auth
        <a href="{{ route('courses.index') }}">Courses</a>
        <a href="{{ route('students.index') }}">Students</a>
        <span class="ml-auto">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>
