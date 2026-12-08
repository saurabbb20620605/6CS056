<x-layouts.app title="Students">
    <div class="page-header">
        <div>
            <h1 class="page-title">Students</h1>
            <p class="page-subtitle">Manage enrolled student profiles and contact records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">+ Create Student</a>
    </div>

    <x-alert />

    <div class="form-group" style="max-width: 380px; margin-bottom: 1.25rem;">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            class="form-control"
            placeholder="Search students..."
            autocomplete="off"
        >
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" style="display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem; margin-top: 1.25rem;">
        <button type="button" id="student-previous" class="btn btn-secondary btn-sm" disabled>
            Previous
        </button>
        <span id="student-page" style="font-size: 0.9rem; font-weight: 600;">
            Page 1
        </span>
        <button type="button" id="student-next" class="btn btn-secondary btn-sm" disabled>
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function escapeStudentHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderStudents(data) {
            if (!data.students || data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            let studentTableRows = '';
            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td><span class="id-pill">#${student.id}</span></td>
                        <td><strong>${escapeStudentHtml(student.name)}</strong></td>
                        <td>${escapeStudentHtml(student.email)}</td>
                        <td>${escapeStudentHtml(student.phone ?? '-')}</td>
                        <td>
                            <div class="actions-group">
                                <a href="/students/${student.id}" class="btn btn-secondary btn-sm">View</a>
                                <a href="/students/${student.id}/edit" class="btn btn-secondary btn-sm">Edit</a>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
            pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {
            const tableBody = document.querySelector('#student-table-body');
            const search = document.querySelector('#student-search').value;

            if (studentController) {
                console.log('[Student Fetch] Aborting previous in-flight request');
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams({ page });
            if (search.trim() !== '') {
                params.set('search', search.trim());
            }

            const url = `/students/data?${params.toString()}`;
            console.log('[Student Fetch] Fetching:', url);

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const data = await response.json();
                console.log('[Student Fetch] Response:', data);

                tableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    console.log('[Student Fetch] Request aborted');
                    return;
                }
                console.error('[Student Fetch] Error:', error);
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" style="color: #dc2626;">Failed to load students. Please try again.</td>
                    </tr>
                `;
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
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 350);
        });
    </script>
</x-layouts.app>