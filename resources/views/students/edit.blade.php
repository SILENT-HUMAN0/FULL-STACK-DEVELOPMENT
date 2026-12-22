<x-layout>
    <section class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Student directory</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Edit student</h1>
            <p class="mt-2 text-sm text-gray-600">Update the contact details for {{ $student->name }}.</p>
        </div>
        <form method="POST" action="{{ route('students.update', $student) }}" class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            @csrf @method('PUT')
            @foreach(['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone'] as $field => $label)
                <div>
                    <label for="{{ $field }}" class="mb-1.5 block text-sm font-medium text-gray-700">{{ $label }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $student->$field) }}"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a href="{{ route('students.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Update Student
                </button>
            </div>
        </form>
    </section>
</x-layout>
