@props(['course'])

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
    <x-form-input name="name" label="Course Name" placeholder="e.g. Full Stack Web Development" :value="$course->name" :full="true" />
    <x-form-input name="duration" label="Duration (Weeks)" type="number" min="1" placeholder="e.g. 12" :value="$course->duration" />
    <x-form-input name="fee" label="Course Fee" type="number" step="0.01" min="0" placeholder="e.g. 15000.00" :value="$course->fee" />

    <div>
        <label for="difficulty" class="mb-1.5 block text-sm font-medium text-gray-700">
            Difficulty Level
        </label>
        <select
            id="difficulty"
            name="difficulty"
            class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm transition-colors focus:outline-none focus:ring-2 {{ $errors->has('difficulty') ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }}"
        >
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? 'Medium') === $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('difficulty')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-gray-700">
            Enrollment Status
        </label>
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="flex h-[38px] cursor-pointer items-center gap-2.5 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm hover:bg-gray-50">
            <input
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                @checked(old('is_active', $course->is_active ?? true))
            >
            <span>Active (Open for Enrollment)</span>
        </label>
        @error('is_active')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <x-form-textarea name="description" label="Description" placeholder="Syllabus overview, prerequisites, and outcomes" :value="$course->description" />
</div>
