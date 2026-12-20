<x-layouts.app title="Student Details" :narrow="true">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-orange-500">Student Record <span class="font-mono text-zinc-400">#{{ $student->id }}</span></p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-950">{{ $student->name }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-zinc-700 hover:border-zinc-950 transition-all">
                &larr; Back
            </a>
            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-lg bg-zinc-950 px-5 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-orange-500 transition-all">
                Edit Student
            </a>
        </div>
    </div>

    <x-alert />

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm ring-1 ring-black/[0.02]">
        <div class="h-1 w-full bg-zinc-950"><div class="h-full w-1/3 bg-orange-500"></div></div>
        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:gap-px bg-zinc-100">
            <div class="bg-white p-6">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Email Address</div>
                <div class="mt-1.5 text-sm font-semibold text-zinc-950">{{ $student->email }}</div>
            </div>

            <div class="bg-white p-6">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Phone Number</div>
                <div class="mt-1.5 text-sm font-semibold text-zinc-950 tabular-nums">{{ $student->phone }}</div>
            </div>

            <div class="bg-white p-6">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Date of Birth</div>
                <div class="mt-1.5 text-sm font-semibold text-zinc-950">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</div>
            </div>

            <div class="bg-white p-6">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Age</div>
                <div class="mt-1.5 text-sm font-semibold text-zinc-950 tabular-nums">{{ $student->age !== null ? $student->age . ' years' : 'Not available' }}</div>
            </div>

            <div class="bg-white p-6 md:col-span-2">
                <div class="text-[11px] font-bold uppercase tracking-widest text-zinc-400">Address</div>
                <div class="mt-2 text-sm leading-relaxed text-zinc-700">{{ $student->address ?? 'Not provided' }}</div>
            </div>
        </div>
    </div>
</x-layouts.app>
