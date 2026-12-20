<x-layouts.app title="Log in" :narrow="true">
    <div class="mx-auto w-full max-w-md py-8 sm:py-16">
        <div class="rounded-2xl border border-zinc-200/80 bg-white p-7 sm:p-9 shadow-xs">
            <div class="mb-7 text-center">
                <span class="mx-auto mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-950 text-xs font-bold text-orange-400">
                    TI
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Welcome back</h1>
                <p class="mt-1.5 text-sm text-zinc-500">Sign in to manage courses and student records.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <x-form-input name="email" label="Email address" type="email" placeholder="name@institute.edu.np" required />
                <x-form-input name="password" label="Password" type="password" placeholder="Enter your password" required />

                <button type="submit" class="mt-2 w-full cursor-pointer rounded-lg bg-zinc-950 px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-orange-600 transition-colors">
                    Sign in
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-zinc-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-zinc-950 underline decoration-zinc-300 underline-offset-4 hover:decoration-orange-500">
                    Create an account
                </a>
            </p>
        </div>
    </div>
</x-layouts.app>
