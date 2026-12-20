<x-layouts.app title="Create Student" :narrow="true">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-orange-500">Directory / New</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-zinc-950">Create Student</h1>
            <p class="mt-1 text-sm text-zinc-500">Register a new student in the training institute.</p>
        </div>
        <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-700 hover:border-zinc-950 hover:text-zinc-950 transition-all">
            &larr; Back to Students
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm ring-1 ring-black/[0.02]">
        <div class="h-1 w-full bg-zinc-950"><div class="h-full w-1/3 bg-orange-500"></div></div>
        <form action="{{ route('students.store') }}" method="POST" class="p-6 sm:p-8">
            @csrf
            <x-students.form :student="new \App\Models\Student()" />

            <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end border-t border-zinc-100 pt-6">
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-200 bg-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-700 hover:border-zinc-950 transition-all">
                    Cancel
                </a>
                <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-orange-500 px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm shadow-orange-500/20 hover:bg-orange-600 transition-all">
                    Create Student
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
