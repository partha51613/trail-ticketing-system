<x-guest-layout>
    <div
        class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-950 p-4 text-slate-100 sm:p-6 lg:p-8"
    >
        <!-- Ambient Glow Spotlights -->
        <div
            class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-orange-500/15 blur-[120px]"
        ></div>
        <div
            class="pointer-events-none absolute -bottom-40 -right-40 h-96 w-96 rounded-full bg-indigo-600/15 blur-[140px]"
        ></div>

        <div class="relative z-10 w-full max-w-md">
            <!-- Brand Logo -->
            <div class="mb-8 flex flex-col items-center">
                <a href="{{ route('login') }}" class="group flex items-center gap-3">
                    <div
                        class="h-12 w-12 rounded-2xl bg-gradient-to-tr from-orange-600 via-orange-500 to-amber-400 p-[1px] shadow-lg shadow-orange-500/25 transition-transform group-hover:scale-105"
                    >
                        <div
                            class="flex h-full w-full items-center justify-center rounded-[15px] bg-slate-950/90 backdrop-blur-sm"
                        >
                            <x-heroicon-o-paper-airplane class="h-6 w-6 -rotate-45 text-orange-400" />
                        </div>
                    </div>
                </a>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-white">{{ __('Reset Password') }}</h1>
                <p class="mt-1 font-mono text-xs uppercase tracking-widest text-slate-400">Trail Account Recovery</p>
            </div>

            <!-- Card -->
            <div
                class="rounded-2xl border border-slate-800/90 bg-slate-900/80 p-6 shadow-2xl shadow-black/50 backdrop-blur-xl sm:p-8"
            >
                <p class="mb-6 text-sm leading-relaxed text-slate-400">
                    {{
                        __(
                            'Forgot your password? No problem. Enter your registered email address and we will send you a secure link to reset it.',
                        )
                    }}
                </p>

                <!-- Session Status -->
                <x-auth-session-status
                    class="mb-4 rounded-xl border border-emerald-800/50 bg-emerald-950/40 p-3 text-sm text-emerald-400"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-300">
                            {{ __('Work Email') }}
                        </label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500"
                            >
                                <x-heroicon-o-at-symbol class="h-4 w-4" />
                            </div>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="name@company.com"
                                class="w-full rounded-xl border border-slate-750 !bg-slate-900 py-2.5 pl-10 pr-4 text-sm !text-white placeholder-slate-500 transition-all focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/30"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-400" />
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-4 py-2.5 text-sm font-bold tracking-wide text-slate-950 shadow-lg shadow-orange-500/20 transition-all hover:from-orange-600 hover:to-amber-600 hover:shadow-orange-500/30 active:scale-[0.99]"
                    >
                        <x-heroicon-o-envelope class="h-4 w-4" />
                        <span>{{ __('Email Password Reset Link') }}</span>
                    </button>

                    <!-- Back to Login -->
                    <div class="border-t border-slate-800/80 pt-3 text-center">
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 transition-colors hover:text-orange-400"
                        >
                            <x-heroicon-o-arrow-left class="h-3.5 w-3.5" />
                            <span>{{ __('Back to login') }}</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
