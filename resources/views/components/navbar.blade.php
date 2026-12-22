<nav class="bg-gray-900 text-white shadow-sm">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="/" class="text-lg font-semibold tracking-tight text-white hover:text-blue-200">
            Training Institute
        </a>
        <div class="flex w-full flex-col gap-1 sm:flex-row sm:flex-wrap sm:items-center sm:gap-2 md:w-auto">
            <a href="/"
                class="rounded-md px-3 py-2 text-sm font-medium {{ request()->is('/') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                Home
            </a>
            @guest
                <a href="{{ route('register') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
            @endguest
            @auth
                <a href="{{ route('courses.index') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <span class="px-3 py-2 text-sm text-gray-300">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white sm:w-auto sm:text-center">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
