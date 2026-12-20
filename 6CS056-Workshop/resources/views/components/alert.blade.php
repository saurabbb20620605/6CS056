@props(['type' => 'success'])

@if(session($type))
    <div class="mb-6 flex items-center gap-2.5 rounded-xl border px-4 py-3 text-sm font-medium {{ $type === 'error' ? 'border-red-200 bg-red-50 text-red-700' : 'border-orange-200/80 bg-orange-50/70 text-orange-900' }}">
        <span class="h-1.5 w-1.5 rounded-full {{ $type === 'error' ? 'bg-red-500' : 'bg-orange-500' }}"></span>
        <span>{{ session($type) }}</span>
    </div>
@endif
