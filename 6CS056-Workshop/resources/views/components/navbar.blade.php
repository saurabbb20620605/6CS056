<header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 backdrop-blur-md">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 h-auto md:h-16 py-3 md:py-0 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}" class="inline-flex items-center gap-2.5 text-zinc-950">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-zinc-950 text-xs font-bold text-orange-400">
                TI
            </span>
            <span class="text-sm font-semibold tracking-tight">Training Institute</span>
        </a>

        <nav class="flex flex-wrap items-center gap-1">
            @auth
                <a href="{{ route('courses.index') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors {{ request()->routeIs('courses.*') ? 'bg-zinc-100 text-zinc-950' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors {{ request()->routeIs('students.*') ? 'bg-zinc-100 text-zinc-950' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50' }}">
                    Students
                </a>

                <span class="hidden md:inline-block h-4 w-px bg-zinc-200 mx-2"></span>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-lg px-3 py-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                        Log out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors {{ request()->routeIs('login') ? 'bg-zinc-100 text-zinc-950' : 'text-zinc-500 hover:text-zinc-900' }}">
                    Log in
                </a>
                <a href="{{ route('register') }}" class="ml-1 rounded-lg bg-zinc-950 px-3.5 py-1.5 text-sm font-medium text-white hover:bg-orange-600 transition-colors">
                    Register
                </a>
            @endguest
        </nav>
    </div>
</header>
