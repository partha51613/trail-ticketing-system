<x-guest-layout>
    <div class="min-h-screen flex flex-col lg:flex-row bg-slate-950 text-slate-100">
        @include('auth.partials.login-hero')

        <!-- Right Column: Dark Login Interface -->
        <div class="w-full lg:w-[46%] flex flex-col justify-between p-6 sm:p-12 lg:p-14 xl:p-18 bg-slate-950">
            <!-- Mobile Brand Bar -->
            <div class="flex lg:hidden items-center justify-between mb-8 pb-4 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-orange-600 to-amber-500 flex items-center justify-center text-white font-bold shadow-md shadow-orange-500/20">
                        <x-heroicon-o-paper-airplane class="w-5 h-5 text-white -rotate-45" />
                    </div>
                    <span class="text-lg font-extrabold tracking-wider text-white">TRAIL</span>
                </div>
                <span class="text-[10px] font-mono uppercase tracking-wider px-2.5 py-1 rounded-full bg-slate-900 border border-slate-800 text-slate-400">
                    {{ __('Sign In') }}
                </span>
            </div>

            <!-- Login Form Container -->
            <div class="my-auto max-w-md w-full mx-auto">
                <div class="mb-8">
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">{{ __('Welcome back') }}</h2>
                    <p class="text-sm text-slate-400 mt-2">
                        {{ __('Enter your credentials to access your workspace.') }}
                    </p>
                </div>

                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                            {{ __('Email address') }}
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <x-heroicon-o-at-symbol class="h-4 w-4" />
                            </div>
                            <input id="email"
                                class="block w-full pl-10 pr-4 py-2.5 text-sm bg-slate-900/90 text-white rounded-xl border border-slate-800 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 placeholder-slate-500 transition-all outline-none"
                                type="email" name="email" value="{{ old('email') }}"
                                placeholder="developer@company.com" required autofocus autocomplete="username" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">
                                {{ __('Password') }}
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-medium text-orange-400 hover:text-orange-300 transition-colors"
                                    href="{{ route('password.request') }}">
                                    {{ __('Forgot password?') }}
                                </a>
                            @endif
                        </div>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <x-heroicon-o-lock-closed class="h-4 w-4" />
                            </div>
                            <input id="password"
                                class="block w-full pl-10 pr-10 py-2.5 text-sm bg-slate-900/90 text-white rounded-xl border border-slate-800 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 placeholder-slate-500 transition-all outline-none"
                                :type="showPassword ? 'text' : 'password'" name="password" placeholder="••••••••••••"
                                required autocomplete="current-password" />

                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-300 focus:outline-none transition-colors"
                                tabindex="-1">
                                <x-heroicon-o-eye x-show="!showPassword" class="h-4 w-4" />
                                <x-heroicon-o-eye-slash x-show="showPassword" x-cloak class="h-4 w-4" />
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <input id="remember_me" type="checkbox"
                                class="rounded border-slate-700 bg-slate-900 text-orange-500 shadow-sm focus:ring-orange-500/30 w-4 h-4 transition cursor-pointer"
                                name="remember">
                            <span class="ms-2.5 text-xs text-slate-400 group-hover:text-slate-200 transition-colors select-none">
                                {{ __('Remember me on this device') }}
                            </span>
                        </label>
                    </div>

                    <!-- Submit -->
                    <div class="pt-2">
                        <button type="submit"
                            class="group w-full relative flex justify-center items-center py-2.5 px-4 rounded-xl shadow-lg shadow-orange-500/20 text-sm font-semibold text-white bg-gradient-to-r from-orange-500 via-orange-600 to-amber-600 hover:from-orange-600 hover:to-amber-700 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950 focus:ring-orange-500 transition-all duration-150">
                            <span>{{ __('Sign In to Workspace') }}</span>
                            <x-heroicon-m-arrow-right class="w-4 h-4 ml-2 transition-transform duration-200 group-hover:translate-x-1" />
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-between text-[11px] text-slate-500 border-t border-slate-900 pt-6 mt-8">
                <span>&copy; {{ date('Y') }} TRAIL Engine.</span>
            </div>
        </div>
    </div>
</x-guest-layout>
