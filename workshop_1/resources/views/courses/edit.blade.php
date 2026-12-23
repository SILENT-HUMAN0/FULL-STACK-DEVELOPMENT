<x-layout>
    <h1 class="text-2xl font-bold mb-4">Edit Course</h1>
    <form method="POST" action="{{ route('courses.update', $course) }}" class="space-y-3 max-w-lg">
        @csrf @method('PUT')
        @foreach(['name' => 'Name', 'duration' => 'Duration', 'fee' => 'Fee', 'difficulty' => 'Difficulty'] as $field => $label)
            <div><label>{{ $label }}</label><input name="{{ $field }}" value="{{ old($field, $course->$field) }}" class="border w-full p-2">@error($field)<p class="text-red-600">{{ $message }}</p>@enderror</div>
        @endforeach
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
</x-layout>
