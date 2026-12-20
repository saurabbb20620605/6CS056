@props(['name', 'label', 'value' => '', 'full' => true])

<div class="{{ $full ? 'md:col-span-2' : '' }}">
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-zinc-700">
        {{ $label }}
    </label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="4"
        {{ $attributes->class([
            'block w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 shadow-xs transition-all focus:outline-none focus:ring-4',
            'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has($name),
            'border-zinc-200 focus:border-orange-500 focus:ring-orange-100' => ! $errors->has($name),
        ]) }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
