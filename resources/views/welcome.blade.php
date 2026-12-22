<x-layout>
    <section class="my-auto grid w-full min-w-0 grid-cols-1 gap-8 py-8 lg:grid-cols-[minmax(0,1.4fr)_minmax(18rem,0.8fr)] lg:items-center">
        <div class="min-w-0 rounded-2xl bg-gray-900 px-6 py-10 text-white shadow-sm sm:px-10 sm:py-14">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-blue-300">
                Training Institute Management System
            </p>
            <h1 class="max-w-2xl text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                Learning and administration, all in one place.
            </h1>
            <p class="mt-5 max-w-xl text-base leading-7 text-gray-300 sm:text-lg">
                Manage courses and student records with a clear, simple workspace built for your institute.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                @guest
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                        Create an account
                    </a>
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-md border border-gray-600 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-800">
                        Log in
                    </a>
                @endguest
                @auth
                    <a href="{{ route('courses.index') }}"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                        Manage courses
                    </a>
                    <a href="{{ route('students.index') }}"
                        class="inline-flex items-center justify-center rounded-md border border-gray-600 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-800">
                        View students
                    </a>
                @endauth
            </div>
        </div>
        <div class="grid min-w-0 gap-4 sm:grid-cols-2 lg:grid-cols-1">
            <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-gray-900">Course management</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Keep course names, duration, fees, and difficulty details together.
                </p>
            </article>
            <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-gray-900">Student records</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Find and manage student contact information from a responsive listing.
                </p>
            </article>
        </div>
    </section>
</x-layout>
