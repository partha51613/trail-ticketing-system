<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-white">{{ __('Profile') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div
                class="border border-transparent bg-white p-4 shadow dark:border-slate-800 dark:bg-slate-900 sm:rounded-lg sm:p-8"
            >
                <div class="max-w-xl">
                    @include ('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div
                class="border border-transparent bg-white p-4 shadow dark:border-slate-800 dark:bg-slate-900 sm:rounded-lg sm:p-8"
            >
                <div class="max-w-xl">
                    @include ('profile.partials.update-password-form')
                </div>
            </div>

            {{-- <div class="p-4 sm:p-8 bg-white dark:bg-slate-900 border border-transparent dark:border-slate-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div> --}}
        </div>
    </div>
</x-app-layout>
