<x-layouts.app title="Course Details" :narrow="true">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-orange-500">Course Record <span class="font-mono text-zinc-400">#{{ $course->id }}</span></p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-950">{{ $course->name }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-zinc-700 hover:border-zinc-950 transition-all">
                &larr; Back
            </a>
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-lg bg-zinc-950 px-5 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-orange-500 transition-all">
                Edit Course
            </a>
        </div>
    </div>

    <x-alert />

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm ring-1 ring-black/[0.02]">
        <div class="h-1 w-full bg-zinc-950"><div class="h-full w-1/3 bg-orange-500"></div></div>
        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:gap-px bg-zinc-100">
            <div class="bg-white p-6">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Status</div>
                <div class="mt-2">
                    @if($course->is_active)
                        <span class="inline-flex items-center gap-2 rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700 ring-1 ring-inset ring-orange-500/20">
                            <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span> Active
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-full bg-zinc-100 px-3 py-1 text-xs font-semibold text-zinc-500">
                            <span class="h-1.5 w-1.5 rounded-full bg-zinc-400"></span> Inactive
                        </span>
                    @endif
                </div>
            </div>

            <div class="bg-white p-6">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Difficulty Level</div>
                <div class="mt-2">
                    @php
                        $diffClasses = match(strtolower($course->difficulty)) {
                            'easy' => 'bg-zinc-100 text-zinc-700',
                            'medium' => 'bg-orange-100 text-orange-800',
                            'hard' => 'bg-zinc-950 text-white',
                            default => 'bg-zinc-100 text-zinc-700',
                        };
                    @endphp
                    <span class="inline-flex rounded-md px-2.5 py-1 text-xs font-bold uppercase tracking-wider {{ $diffClasses }}">
                        {{ $course->difficulty }}
                    </span>
                </div>
            </div>

            <div class="bg-white p-6">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Duration</div>
                <div class="mt-1.5 text-lg font-bold text-zinc-950 tabular-nums">{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</div>
            </div>

            <div class="bg-white p-6">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Course Fee</div>
                <div class="mt-1.5 text-lg font-bold text-zinc-950 tabular-nums">Rs. {{ number_format($course->fee, 2) }}</div>
            </div>

            <div class="bg-white p-6 md:col-span-2">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Created By</div>
                <div class="mt-1.5 text-sm font-semibold text-zinc-900">{{ $course->user->name ?? 'Unknown' }} <span class="font-normal text-zinc-400">&middot; {{ $course->user->email ?? '' }}</span></div>
            </div>

            <div class="bg-white p-6 md:col-span-2">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Description</div>
                <div class="mt-2 text-sm leading-relaxed text-zinc-700">{{ $course->description ?? 'No description provided.' }}</div>
            </div>
        </div>
    </div>
</x-layouts.app>
