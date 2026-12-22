<x-layout>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Course catalog</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-2 text-sm text-gray-600">Browse, search, and manage the courses offered by your institute.</p>
        </div>
        <a href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            Add Course
        </a>
    </div>
    <div class="mb-5">
        <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-100">
                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->id }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->duration }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">Rs. {{ number_format((float) $course->fee, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->difficulty }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-700 hover:text-blue-900">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-700 hover:text-blue-900">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {
        if (courseController) courseController.abort();
        courseController = new AbortController();
        const params = new URLSearchParams({ search });
        try {
            const response = await fetch(`{{ route('courses.search') }}?${params}`, { signal: courseController.signal });
            if (!response.ok) throw new Error(`Search failed (${response.status})`);
            const courses = await response.json();
            courseResults.innerHTML = courses.length
                ? courses.map(buildTableRow).join('')
                : '<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td></tr>';
        } catch (error) {
            if (error.name !== 'AbortError') {
                courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-red-600">Unable to load courses. Please try again.</td></tr>';
            }
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 300);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        return `<tr class="hover:bg-gray-50">
            <td class="whitespace-nowrap px-4 py-3 text-gray-600">${course.id}</td>
            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${course.name}</td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-600">${course.duration}</td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-600">Rs. ${Number(course.fee).toFixed(2)}</td>
            <td class="whitespace-nowrap px-4 py-3 text-gray-600">${course.difficulty}</td>
            <td class="whitespace-nowrap px-4 py-3">
                <div class="flex items-center gap-3">
                <a class="font-medium text-blue-700 hover:text-blue-900" href="/courses/${course.id}">View</a>
                <a class="font-medium text-blue-700 hover:text-blue-900" href="/courses/${course.id}/edit">Edit</a>
                <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
                </form>
                </div>
            </td>
        </tr>`;
    }
    </script>
</x-layout>
