<x-layout>
    <section class="mx-auto w-full max-w-4xl">
        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Course details</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $course->name }}</h1>
            <p class="mt-2 text-sm text-gray-600">Review the course information below.</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Course name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->duration }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">Rs. {{ number_format((float) $course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->difficulty }}</dd>
                </div>
            </dl>
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-between">
                <a href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Back to courses
                </a>
                <a href="{{ route('courses.edit', $course) }}"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Edit Course
                </a>
            </div>
        </div>
    </section>
</x-layout>
