<x-layout>
    <h1 class="text-2xl font-bold mb-4">{{ $course->name }}</h1>
    <p><strong>Duration:</strong> {{ $course->duration }}</p>
    <p><strong>Fee:</strong> Rs. {{ number_format((float) $course->fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <a href="{{ route('courses.index') }}" class="text-blue-600">Back to courses</a>
</x-layout>
