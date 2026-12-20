<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Courses</h1>
            <p class="mt-1 text-sm text-zinc-500">Manage training programs, duration, fees, and enrollment status.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-lg bg-zinc-950 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-orange-600 transition-colors whitespace-nowrap">
            + Create Course
        </a>
    </div>

    <x-alert />

    <div class="overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-xs">
        <div class="border-b border-zinc-100 p-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full max-w-sm">
                <label for="course-search" class="sr-only">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    class="block w-full rounded-lg border border-zinc-200 bg-zinc-50/70 px-3.5 py-2 text-sm text-zinc-900 placeholder:text-zinc-400 transition-all focus:bg-white focus:border-orange-500 focus:outline-none focus:ring-4 focus:ring-orange-100"
                    placeholder="Search courses by name..."
                    autocomplete="off"
                >
            </div>
            <span class="text-xs font-medium text-zinc-400">Live search enabled</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="border-b border-zinc-100 bg-zinc-50/70">
                    <tr>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">ID</th>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">Course</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="px-5 py-3 text-xs font-medium text-zinc-500">Created By</th>
                        @endif
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">Duration</th>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">Fee</th>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">Difficulty</th>
                        <th class="px-5 py-3 text-xs font-medium text-zinc-500">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-zinc-500">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-zinc-100">
                    @forelse($courses as $course)
                        <tr class="hover:bg-zinc-50/70 transition-colors">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-zinc-400">#{{ $course->id }}</td>
                            <td class="px-5 py-3.5 font-medium text-zinc-950">{{ $course->name }}</td>
                            @if(auth()->user()->role === 'admin')
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <div class="text-sm font-medium text-zinc-800">{{ $course->user->name ?? 'Unknown' }}</div>
                                    <div class="text-xs text-zinc-400">{{ $course->user->email ?? '' }}</div>
                                </td>
                            @endif
                            <td class="whitespace-nowrap px-5 py-3.5 text-zinc-600 tabular-nums">{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium text-zinc-900 tabular-nums">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                @php
                                    $diffClasses = match(strtolower($course->difficulty)) {
                                        'easy' => 'bg-zinc-100 text-zinc-600',
                                        'medium' => 'bg-orange-50 text-orange-700',
                                        'hard' => 'bg-zinc-900 text-white',
                                        default => 'bg-zinc-100 text-zinc-600',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $diffClasses }}">
                                    {{ $course->difficulty }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                @if($course->is_active)
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-zinc-300"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('courses.show', $course) }}" class="rounded-md px-2.5 py-1 text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-colors">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="rounded-md px-2.5 py-1 text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-colors">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" class="px-5 py-12 text-center text-sm text-zinc-400">No courses found.</td>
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
            return String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function getDifficultyClasses(level) {
            switch (String(level || '').toLowerCase()) {
                case 'easy': return 'bg-zinc-100 text-zinc-600';
                case 'medium': return 'bg-orange-50 text-orange-700';
                case 'hard': return 'bg-zinc-900 text-white';
                default: return 'bg-zinc-100 text-zinc-600';
            }
        }

        function buildTableRow(course, isAdmin) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const weekLabel = Number(course.duration) === 1 ? 'week' : 'weeks';
            const difficultyClasses = getDifficultyClasses(course.difficulty);
            const statusBadge = course.is_active
                ? '<span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-700"><span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span> Active</span>'
                : '<span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-400"><span class="h-1.5 w-1.5 rounded-full bg-zinc-300"></span> Inactive</span>';

            const ownerCell = isAdmin
                ? `<td class="whitespace-nowrap px-5 py-3.5"><div class="text-sm font-medium text-zinc-800">${escapeHtml(course.user?.name || 'Unknown')}</div><div class="text-xs text-zinc-400">${escapeHtml(course.user?.email || '')}</div></td>`
                : '';

            return `
                <tr class="hover:bg-zinc-50/70 transition-colors">
                    <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-zinc-400">#${course.id}</td>
                    <td class="px-5 py-3.5 font-medium text-zinc-950">${escapeHtml(course.name)}</td>
                    ${ownerCell}
                    <td class="whitespace-nowrap px-5 py-3.5 text-zinc-600 tabular-nums">${course.duration} ${weekLabel}</td>
                    <td class="whitespace-nowrap px-5 py-3.5 font-medium text-zinc-900 tabular-nums">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-5 py-3.5"><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ${difficultyClasses}">${escapeHtml(course.difficulty)}</span></td>
                    <td class="whitespace-nowrap px-5 py-3.5">${statusBadge}</td>
                    <td class="whitespace-nowrap px-5 py-3.5">
                        <div class="flex items-center justify-end gap-1">
                            <a href="/courses/${course.id}" class="rounded-md px-2.5 py-1 text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-colors">View</a>
                            <a href="/courses/${course.id}/edit" class="rounded-md px-2.5 py-1 text-xs font-medium text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950 transition-colors">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors whitespace-nowrap">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseAbortController) courseAbortController.abort();
            courseAbortController = new AbortController();
            const url = `/courses/search?${new URLSearchParams({ search }).toString()}`;
            try {
                const response = await fetch(url, { headers: { 'Accept': 'application/json' }, signal: courseAbortController.signal });
                if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
                const data = await response.json();
                const colSpan = data.is_admin ? 8 : 7;
                if (!data.courses || data.courses.length === 0) {
                    courseResults.innerHTML = `<tr><td colspan="${colSpan}" class="px-5 py-12 text-center text-sm text-zinc-400">No courses found.</td></tr>`;
                    return;
                }
                courseResults.innerHTML = data.courses.map(course => buildTableRow(course, data.is_admin)).join('');
            } catch (error) {
                if (error.name === 'AbortError') return;
                const colSpan = isAdminUser ? 8 : 7;
                courseResults.innerHTML = `<tr><td colspan="${colSpan}" class="px-5 py-8 text-center text-sm text-red-600">Failed to load courses. Please try again.</td></tr>`;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const term = this.value;
            searchTimeout = setTimeout(() => searchCourses(term), 350);
        });
    </script>
</x-layouts.app>
