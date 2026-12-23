<x-layout>
    <h1 class="text-2xl font-bold mb-4">Login</h1>
    <form method="POST" action="{{ route('login.submit') }}" class="space-y-3 max-w-md">
        @csrf
        <div><label>Email</label><input type="email" name="email" value="{{ old('email') }}" class="border w-full p-2">@error('email')<p class="text-red-600">{{ $message }}</p>@enderror</div>
        <div><label>Password</label><input type="password" name="password" class="border w-full p-2"></div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Log In</button>
    </form>
</x-layout>
