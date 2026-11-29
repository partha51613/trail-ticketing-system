use App\Models\Ticket; use Illuminate\Support\Facades\Auth; use App\Models\Project; use App\Models\User; use
Illuminate\Support\Facades\DB;
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-slate-400">
            <a
                href="{{ route('projects.index') }}"
                class="flex items-center gap-1 transition-colors hover:text-gray-900 dark:hover:text-white"
            >
                <x-heroicon-m-folder class="h-4 w-4 text-gray-400 dark:text-slate-500" />
                <span>{{ __('Projects') }}</span>
            </a>
            <x-heroicon-m-chevron-right class="h-3.5 w-3.5 text-gray-300 dark:text-slate-600" />
            <span class="font-medium text-gray-900 dark:text-white">{{ __('Create Project') }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div
                class="shadow-xs overflow-hidden rounded-xl border border-gray-200/80 bg-white dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="p-6 sm:p-8">
                    <div class="mb-6">
                        <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ __('Create new project') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
                            {{
                                __(
                                    'Set up project information and assign team managers.',
                                )
                            }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('projects.store') }}" class="space-y-6">
                        @csrf

                        <!-- Project Name & Project Code in a 2-Column Responsive Grid -->
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <!-- Project Name (Takes 2/3 width) -->
                            <div class="sm:col-span-2">
                                <x-input-label
                                    for="name"
                                    :value="__('Project Name')"
                                    class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                                />
                                <x-text-input
                                    id="name"
                                    name="name"
                                    type="text"
                                    class="shadow-xs mt-1.5 block w-full rounded-xl border-gray-200/90 bg-white text-sm text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder-slate-500"
                                    :value="old('name')"
                                    required
                                    autofocus
                                    placeholder="e.g. Website Redesign"
                                />
                                <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
                            </div>

                            <!-- Project Code (Takes 1/3 width) -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <x-input-label
                                        for="code"
                                        :value="__('Code / Key')"
                                        class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                                    />
                                    <span
                                        class="text-[10px] font-medium uppercase text-gray-400 dark:text-slate-500"
                                        >{{ __('2-6 chars') }}</span
                                    >
                                </div>
                                <x-text-input
                                    id="code"
                                    name="code"
                                    type="text"
                                    maxlength="6"
                                    class="shadow-xs mt-1.5 block w-full rounded-xl border-gray-200/90 bg-white font-mono text-sm uppercase tracking-wider text-gray-900 placeholder:normal-case placeholder:tracking-normal focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder-slate-500"
                                    :value="old('code')"
                                    required
                                    placeholder="e.g. WEB"
                                />
                                <x-input-error class="mt-1.5" :messages="$errors->get('code')" />
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label
                                for="description"
                                :value="__('Description')"
                                class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                            />
                            <textarea
                                id="description"
                                name="description"
                                rows="3"
                                class="shadow-2xs mt-1.5 block w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900 placeholder-gray-400 focus:border-gray-900 focus:ring-gray-900 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder-slate-500 dark:focus:border-brand-500 dark:focus:ring-brand-500"
                                placeholder="Brief summary of the goals and deliverables..."
                                >{{ old('description') }}</textarea
                            >
                            <x-input-error class="mt-1.5" :messages="$errors->get('description')" />
                        </div>

                        <!-- Project Managers Selection -->
                        <div class="pt-2">
                            <x-input-label
                                :value="__('Assign Project Managers')"
                                class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                            />
                            <p class="mb-3 mt-0.5 text-xs text-gray-400 dark:text-slate-500">
                                {{
                                    __(
                                        'Assigned managers can close, reassign, and manage tickets in this project.',
                                    )
                                }}
                            </p>

                            @if ($managers->isEmpty())
                                <div
                                    class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-center dark:border-slate-700 dark:bg-slate-800/60"
                                >
                                    <p class="text-xs italic text-gray-500 dark:text-slate-400">
                                        {{
                                            __(
                                                'No users with the "manager" role currently exist.',
                                            )
                                        }}
                                    </p>
                                </div>
                            @else
                                <div
                                    class="grid max-h-56 grid-cols-1 gap-2.5 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50/50 p-2.5 dark:border-slate-800 dark:bg-slate-950/60 sm:grid-cols-2"
                                >
                                    @foreach ($managers as $manager)
                                        <label
                                            class="shadow-2xs flex cursor-pointer items-center gap-3 rounded-md border border-gray-200/60 bg-white p-2.5 transition-colors hover:border-gray-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700"
                                        >
                                            <input
                                                type="checkbox"
                                                name="manager_ids[]"
                                                value="{{ $manager->id }}"
                                                class="shadow-2xs rounded border-gray-300 bg-white text-gray-900 focus:ring-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-brand-500 dark:focus:ring-brand-500"
                                                @checked (is_array(old('manager_ids')) && in_array($manager->id, old('manager_ids')))
                                            />
                                            <div class="min-w-0 flex-1">
                                                <div class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $manager->name }}
                                                </div>
                                                <div class="truncate text-xs text-gray-400 dark:text-slate-400">
                                                    {{ $manager->email }}
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                            <x-input-error class="mt-1.5" :messages="$errors->get('manager_ids')" />
                        </div>

                        <!-- Actions -->
                        <div
                            class="flex items-center justify-end gap-3 border-t border-gray-100 pt-4 dark:border-slate-800"
                        >
                            <a
                                href="{{ route('projects.index') }}"
                                class="px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:text-gray-900 dark:text-slate-400 dark:hover:text-white"
                            >
                                {{ __('Cancel') }}
                            </a>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-x-2 rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-gray-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-900 dark:bg-brand-500 dark:hover:bg-brand-600 dark:focus-visible:outline-brand-500"
                            >
                                <x-heroicon-m-check class="h-4 w-4" />
                                <span>{{ __('Create Project') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
