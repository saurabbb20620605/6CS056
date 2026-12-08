<x-layouts.app title="Courses">
    <div class="page-header">
        <div>
            <h1 class="page-title">Courses</h1>
            <p class="page-subtitle">Manage training programs, duration, fees, and enrollment status.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Create Course</a>
    </div>

    <x-alert />

    <div class="form-group" style="max-width: 380px; margin-bottom: 1.25rem;">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            class="form-control"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course Name</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Created By</th>
                        @endif
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr>
                            <td><span class="id-pill">#{{ $course->id }}</span></td>
                            <td><strong>{{ $course->name }}</strong></td>
                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <span class="badge badge-active">{{ $course->user->name ?? 'Unknown' }}</span>
                                    <div style="font-size: 0.78rem; color: var(--muted);">{{ $course->user->email ?? '' }}</div>
                                </td>
                            @endif
                            <td>{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</td>
                            <td>Rs. {{ number_format($course->fee, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($course->difficulty) }}">
                                    {{ $course->difficulty }}
                                </span>
                            </td>
                            <td>
                                @if($course->is_active)
                                    <span class="badge badge-active">Active</span>
                                @else
                                    <span class="badge badge-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions-group">
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary btn-sm">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const isAdminUser = @json(auth()->user()->role === 'admin');
        let searchTimeout = null;
        let courseAbortController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function buildTableRow(course, isAdmin) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const weekLabel = Number(course.duration) === 1 ? 'week' : 'weeks';
            const difficultyClass = String(course.difficulty || '').toLowerCase();
            const statusBadge = course.is_active
                ? '<span class="badge badge-active">Active</span>'
                : '<span class="badge badge-inactive">Inactive</span>';

            const ownerCell = isAdmin
                ? `<td>
                        <span class="badge badge-active">${escapeHtml(course.user?.name || 'Unknown')}</span>
                        <div style="font-size: 0.78rem; color: var(--muted);">${escapeHtml(course.user?.email || '')}</div>
                   </td>`
                : '';

            return `
                <tr>
                    <td><span class="id-pill">#${course.id}</span></td>
                    <td><strong>${escapeHtml(course.name)}</strong></td>
                    ${ownerCell}
                    <td>${course.duration} ${weekLabel}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td><span class="badge badge-${difficultyClass}">${escapeHtml(course.difficulty)}</span></td>
                    <td>${statusBadge}</td>
                    <td>
                        <div class="actions-group">
                            <a href="/courses/${course.id}" class="btn btn-secondary btn-sm">View</a>
                            <a href="/courses/${course.id}/edit" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="/courses/${course.id}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseAbortController) {
                console.log('[Course Search] Aborting previous in-flight request');
                courseAbortController.abort();
            }
            courseAbortController = new AbortController();

            const params = new URLSearchParams({ search });
            const url = `/courses/search?${params.toString()}`;
            console.log('[Course Search] Fetching:', url);

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseAbortController.signal,
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const data = await response.json();
                console.log('[Course Search] Response:', data);

                const colSpan = data.is_admin ? 8 : 7;

                if (!data.courses || data.courses.length === 0) {
                    courseResults.innerHTML = `<tr><td colspan="${colSpan}">No courses found.</td></tr>`;
                    return;
                }

                courseResults.innerHTML = data.courses
                    .map(course => buildTableRow(course, data.is_admin))
                    .join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    console.log('[Course Search] Request aborted');
                    return;
                }
                console.error('[Course Search] Error:', error);
                const colSpan = isAdminUser ? 8 : 7;
                courseResults.innerHTML = `<tr><td colspan="${colSpan}" style="color: #dc2626;">Failed to load courses. Please try again.</td></tr>`;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const term = this.value;
            searchTimeout = setTimeout(() => {
                searchCourses(term);
            }, 350);
        });
    </script>
</x-layouts.app>