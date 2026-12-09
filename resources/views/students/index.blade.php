<x-layout>
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Students</h1>
        <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Create Student</a>
    </div>
    <div class="mb-4">
        <label for="student-search" class="block mb-1">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." class="border w-full p-2">
    </div>
    <table class="w-full bg-white">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody id="student-table-body"></tbody>
    </table>
    <div id="student-pagination" class="mt-4 flex items-center gap-4">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
    </div>
    <script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    function renderStudents(data) {
        if (data.students.length === 0) {
            return '<tr><td colspan="5">No students found.</td></tr>';
        }
        return data.students.map(student => `
            <tr>
                <td>${student.id}</td><td>${student.name}</td><td>${student.email}</td><td>${student.phone ?? ''}</td>
                <td>
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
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
                '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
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
