<x-layouts.app title="Register" :narrow="true">
    <div class="mx-auto w-full max-w-md py-8 sm:py-16">
        <div class="rounded-2xl border border-zinc-200/80 bg-white p-7 sm:p-9 shadow-xs">
            <div class="mb-7 text-center">
                <span class="mx-auto mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-950 text-xs font-bold text-orange-400">
                    TI
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Create an account</h1>
                <p class="mt-1.5 text-sm text-zinc-500">Get started with the Training Institute portal.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <x-form-input name="name" label="Full name" placeholder="e.g. Saurab Uprety" required />
                <x-form-input name="email" label="Email address" type="email" placeholder="name@institute.edu.np" required />
                <x-form-input name="password" label="Password" type="password" placeholder="Minimum 8 characters" required />
                <x-form-input name="password_confirmation" label="Confirm password" type="password" placeholder="Re-enter password" required />

                <button type="submit" class="mt-2 w-full cursor-pointer rounded-lg bg-zinc-950 px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-orange-600 transition-colors">
                    Create account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-zinc-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-zinc-950 underline decoration-zinc-300 underline-offset-4 hover:decoration-orange-500">
                    Sign in
                </a>
            </p>
        </div>
    </div>
</x-layouts.app>
