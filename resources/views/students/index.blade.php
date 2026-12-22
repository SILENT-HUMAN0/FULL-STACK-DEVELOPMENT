<x-layout>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Student directory</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-2 text-sm text-gray-600">Search and manage student contact records.</p>
        </div>
        <a href="{{ route('students.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            Add Student
        </a>
    </div>
    <div class="mb-5">
        <label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search students</label>
        <input type="search" id="student-search" placeholder="Search students..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Email</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
    <div id="student-pagination" class="mt-4 flex flex-wrap items-center justify-center gap-3 sm:justify-end">
        <button type="button" id="student-previous" disabled
            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
            Previous
        </button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next"
            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>
    </div>
    <script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    function renderStudents(data) {
        if (data.students.length === 0) {
            return '<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No students found.</td></tr>';
        }
        return data.students.map(student => `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.id}</td>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${student.name}</td>
                <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.email}</td>
                <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.phone ?? ''}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center gap-3">
                        <a class="font-medium text-blue-700 hover:text-blue-900" href="/students/${student.id}">View</a>
                        <a class="font-medium text-blue-700 hover:text-blue-900" href="/students/${student.id}/edit">Edit</a>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function updateStudentPagination(current, last) {
        document.querySelector('#student-previous').disabled = current === 1;
        document.querySelector('#student-next').disabled = current === last;
        document.querySelector('#student-page').textContent = `Page ${current}`;
    }

    async function loadStudents(page = 1) {
        if (studentController) studentController.abort();
        studentController = new AbortController();
        const search = document.querySelector('#student-search').value.trim();
        const params = new URLSearchParams({ page: String(page), search });
        try {
            const response = await fetch(`{{ route('students.data') }}?${params}`, {
                signal: studentController.signal,
            });
            if (!response.ok) throw new Error(`Student request failed (${response.status})`);
            const data = await response.json();
            document.querySelector('#student-table-body').innerHTML = renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') return;
            document.querySelector('#student-table-body').innerHTML =
                '<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-red-600">Unable to load students. Please try again.</td></tr>';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    document.querySelector('#student-search').addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
    });
    </script>
</x-layout>
