<x-layout>
    <h1 class="text-2xl font-bold mb-4">{{ $student->name }}</h1>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <a href="{{ route('students.index') }}" class="text-blue-600">Back to students</a>
</x-layout>
