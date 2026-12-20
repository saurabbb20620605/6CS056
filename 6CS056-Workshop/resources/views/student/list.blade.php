<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Students</h1>
            <p class="mt-1 text-sm text-zinc-500">Manage enrolled student profiles and contact records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-lg bg-zinc-950 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-orange-600 transition-colors whitespace-nowrap">
            + Create Student
        </a>
    </div>

    <x-alert />

    <div class="overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-xs">
        <div class="border-b border-zinc-100 p-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full max-w-sm">
                <label for="student-search" class="sr-only">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    class="block w-full rounded-lg border border-zinc-200 bg-zinc-50/70 px-3.5 py-2 text-sm text-zinc-900 placeholder:text-zinc-400 transition-all focus:bg-white focus:border-orange-500 focus:outline-none focus:ring-4 focus:ring-orange-100"
                    placeholder="Search students by name or email..."
                    autocomplete="off"
                >
            </div>
            <span class="text-xs font-medium text-zinc-400">10 per page</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="border-b border-zinc-100 bg-zinc-50/70">
                    <tr>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">ID</th>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">Name</th>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">Email</th>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">Phone</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-zinc-500">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-zinc-100">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between border-t border-zinc-100 bg-zinc-50/40 px-5 py-3">
            <span id="student-page" class="text-xs font-medium text-zinc-500">Page 1</span>
            <div class="flex items-center gap-2">
                <button type="button" id="student-previous" class="cursor-pointer rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-40 transition-colors" disabled>
                    Previous
                </button>
                <button type="button" id="student-next" class="cursor-pointer rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-40 transition-colors" disabled>
                    Next
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function escapeStudentHtml(value) {
            return String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function renderStudents(data) {
            if (!data.students || data.students.length === 0) {
                return `<tr><td colspan="5" class="px-5 py-12 text-center text-sm text-zinc-400">No students found.</td></tr>`;
            }
            return data.students.map(student => `
                <tr class="hover:bg-zinc-50/70 transition-colors">
                    <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-zinc-400">#${student.id}</td>
                    <td class="px-5 py-3.5 font-medium text-zinc-950">${escapeStudentHtml(student.name)}</td>
                    <td class="px-5 py-3.5 text-zinc-600">${escapeStudentHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-5 py-3.5 text-zinc-600 tabular-nums">${escapeStudentHtml(student.phone ?? '-')}</td>
                    <td class="whitespace-nowrap px-5 py-3.5">
                        <div class="flex items-center justify-end gap-1">
                            <a href="/students/${student.id}" class="rounded-md px-2.5 py-1 text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-colors">View</a>
                            <a href="/students/${student.id}/edit" class="rounded-md px-2.5 py-1 text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-colors">Edit</a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage <= 1;
            document.querySelector('#student-next').disabled = currentPage >= lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {
            const tableBody = document.querySelector('#student-table-body');
            const search = document.querySelector('#student-search').value;
            if (studentController) studentController.abort();
            studentController = new AbortController();

            const params = new URLSearchParams({ page });
            if (search.trim() !== '') params.set('search', search.trim());

            try {
                const response = await fetch(`/students/data?${params.toString()}`, { headers: { 'Accept': 'application/json' }, signal: studentController.signal });
                if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
                const data = await response.json();
                tableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;
                tableBody.innerHTML = `<tr><td colspan="5" class="px-5 py-8 text-center text-sm text-red-600">Failed to load students. Please try again.</td></tr>`;
            }
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));
        document.querySelector('#student-next').addEventListener('click', () => { if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1); });
        document.querySelector('#student-previous').addEventListener('click', () => { if (currentStudentPage > 1) loadStudents(currentStudentPage - 1); });
        document.querySelector('#student-search').addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 350);
        });
    </script>
</x-layouts.app>
