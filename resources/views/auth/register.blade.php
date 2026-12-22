<x-layout>
    <section class="mx-auto my-auto w-full max-w-md">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Get started</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900">Create your account</h1>
                <p class="mt-2 text-sm text-gray-600">Register to manage courses and student records.</p>
            </div>
            <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" type="password" name="password"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
                <button class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Create Account
                </button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-600">
                Already registered?
                <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-blue-900">Log in</a>
            </p>
        </div>
    </section>
</x-layout>
