<x-guest-layout>
    <div class="flex min-h-screen flex-col bg-slate-950 text-slate-100 lg:flex-row">
        @include ('auth.partials.login-hero')

        <!-- Right Column: Dark Login Interface -->
        <div class="flex w-full flex-col justify-between bg-slate-950 p-6 sm:p-12 lg:w-[46%] lg:p-14 xl:p-20">
            <!-- Mobile Brand Bar -->
            <div class="mb-8 flex items-center justify-between border-b border-slate-800 pb-4 lg:hidden">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-tr from-orange-600 to-amber-500 font-bold text-white shadow-md shadow-orange-500/20"
                    >
                        <x-heroicon-o-paper-airplane class="h-5 w-5 -rotate-45 text-white" />
                    </div>
                  
                </div>
                <span
                    class="rounded-full border border-slate-800 bg-slate-900 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-slate-400"
                >
                    {{ __('Sign In') }}
                </span>
            </div>

            <!-- Login Form Container -->
            <div class="mx-auto my-auto w-full max-w-md">
                <div class="mb-8">
                    <h2 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                        {{ __('Welcome back') }}
                    </h2>
                    <p class="mt-2 text-sm text-slate-400">
                        {{ __('Enter your credentials to access your workspace.') }}
                    </p>
                </div>

                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label
                            for="email"
                            class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-300"
                        >
                            {{ __('Email address') }}
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500"
                            >
                                <x-heroicon-o-at-symbol class="h-4 w-4" />
                            </div>
                            <input
                                id="email"
                                class="block w-full rounded-xl border border-slate-800 bg-slate-900/90 py-2.5 pl-10 pr-4 text-sm text-white placeholder-slate-500 outline-none transition-all focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="developer@company.com"
                                required
                                autofocus
                                autocomplete="username"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label
                                for="password"
                                class="block text-xs font-semibold uppercase tracking-wider text-slate-300"
                            >
                                {{ __('Password') }}
                            </label>
                            @if (Route::has('password.request'))
                                <a
                                    class="text-xs font-medium text-orange-400 transition-colors hover:text-orange-300"
                                    href="{{ route('password.request') }}"
                                >
                                    {{ __('Forgot password?') }}
                                </a>
                            @endif
                        </div>
                        <div class="relative rounded-xl shadow-sm">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500"
                            >
                                <x-heroicon-o-lock-closed class="h-4 w-4" />
                            </div>
                            <input
                                id="password"
                                class="block w-full rounded-xl border border-slate-800 bg-slate-900/90 py-2.5 pl-10 pr-10 text-sm text-white placeholder-slate-500 outline-none transition-all focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                placeholder="••••••••••••"
                                required
                                autocomplete="current-password"
                            />

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500 transition-colors hover:text-slate-300 focus:outline-none"
                                tabindex="-1"
                            >
                                <x-heroicon-o-eye x-show="!showPassword" class="h-4 w-4" />
                                <x-heroicon-o-eye-slash x-show="showPassword" x-cloak class="h-4 w-4" />
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="group inline-flex cursor-pointer items-center">
                            <input
                                id="remember_me"
                                type="checkbox"
                                class="h-4 w-4 cursor-pointer rounded border-slate-700 bg-slate-900 text-orange-500 shadow-sm transition focus:ring-orange-500/30"
                                name="remember"
                            />
                            <span
                                class="ms-2.5 select-none text-xs text-slate-400 transition-colors group-hover:text-slate-200"
                            >
                                {{ __('Remember me on this device') }}
                            </span>
                        </label>
                    </div>

                    <!-- Submit -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="group relative flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-orange-500 via-orange-600 to-amber-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-orange-500/20 transition-all duration-150 hover:from-orange-600 hover:to-amber-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 focus:ring-offset-slate-950 active:scale-[0.99]"
                        >
                            <span>{{ __('Sign In to Workspace') }}</span>
                            <x-heroicon-m-arrow-right
                                class="ml-2 h-4 w-4 transition-transform duration-200 group-hover:translate-x-1"
                            />
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div
                class="mt-8 flex items-center justify-between border-t border-slate-900 pt-6 text-[11px] text-slate-500"
            >
                <span>&copy; {{ date('Y') }} TRAIL Engine.</span>
                <span class="font-mono text-slate-400">{{ config('app.version') }}</span>
            </div>
        </div>
    </div>
</x-guest-layout>
