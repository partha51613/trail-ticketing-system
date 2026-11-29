@if ($projects->isEmpty())
    <div class="card border-dashed border-gray-300 p-12 text-center dark:border-slate-700">
        <div
            class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl border border-transparent bg-brand-50 text-brand-500 dark:border-brand-800/30 dark:bg-brand-950/40 dark:text-brand-400"
        >
            <x-heroicon-o-folder class="h-6 w-6" />
        </div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('No projects found') }}</h3>
        <p class="mx-auto mt-1 max-w-sm text-sm text-gray-500 dark:text-slate-400">
            {{
                __(
                    'Get started by creating your first workspace and assigning managers.',
                )
            }}
        </p>
        @can ('create', App\Models\Project::class)
            <div class="mt-6">
                <a href="{{ route('projects.create') }}" class="btn-primary py-2.5">
                    <x-heroicon-m-plus class="h-4 w-4" />
                    <span>{{ __('Create Project') }}</span>
                </a>
            </div>
        @endcan
    </div>
@else
    <div class="space-y-4">
        @foreach ($projects as $project)
            <div
                class="card group p-6 transition-all duration-200 hover:border-brand-200 hover:shadow-md dark:hover:border-brand-700/60 sm:p-7"
            >
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <!-- Left: Project Details & Managers -->
                    <div class="flex min-w-0 flex-1 items-start gap-4">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-brand-100 bg-brand-50 text-lg font-bold text-brand-600 shadow-sm dark:border-brand-800/50 dark:bg-brand-950/40 dark:text-brand-400"
                        >
                            {{ strtoupper(substr($project->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-3">
                                <a
                                    href="{{ route('projects.show', $project) }}"
                                    class="text-lg font-semibold text-gray-900 transition-colors hover:text-brand-600 dark:text-white dark:hover:text-brand-400"
                                >
                                    {{ $project->name }}
                                </a>
                                <span class="text-xs font-medium text-gray-400 dark:text-slate-500">
                                    {{ __('Added') }} {{ $project->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <p class="line-clamp-2 max-w-2xl text-sm leading-relaxed text-gray-500 dark:text-slate-400">
                                {{
                                    $project->description ?:
                                        __('No project description provided.')
                                }}
                            </p>

                            <!-- Assigned Managers -->
                            <div class="flex items-center gap-2 pt-2">
                                <span
                                    class="text-xs font-medium uppercase tracking-wider text-gray-400 dark:text-slate-500"
                                >
                                    {{ __('Managers:') }}
                                </span>
                                @if ($project->managers->isEmpty())
                                    <span
                                        class="text-xs italic text-gray-400 dark:text-slate-500"
                                        >{{ __('None assigned') }}</span
                                    >
                                @else
                                    <div class="flex items-center -space-x-1.5 overflow-hidden">
                                        @foreach ($project->managers->take(4) as $manager)
                                            <x-ui.avatar
                                                :name="$manager->name"
                                                size="lg"
                                                class="h-7 w-7 ring-2 ring-white dark:ring-slate-900"
                                            />
                                        @endforeach
                                    </div>
                                    <span class="ml-1 text-xs font-medium text-gray-600 dark:text-slate-300">
                                        {{ $project->managers->pluck('name')->join(', ') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Center/Right: Ticket Distribution Summary -->
                    <div
                        class="flex shrink-0 flex-col justify-center gap-2 rounded-xl border border-gray-100 bg-gray-50/70 px-5 py-2.5 dark:border-slate-800 dark:bg-slate-850/70 sm:px-6"
                    >
                        <div
                            class="flex items-center justify-between gap-5 divide-x divide-gray-200/70 dark:divide-slate-800 sm:justify-start sm:gap-7"
                        >
                            <div class="pr-1 text-center sm:pr-0 sm:text-left">
                                <div
                                    class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-400"
                                >
                                    {{ __('Total') }}
                                </div>
                                <div
                                    class="mt-0.5 text-center text-lg font-bold leading-none text-gray-900 dark:text-white sm:text-xl"
                                >
                                    {{ $project->total_tickets_count }}
                                </div>
                            </div>

                            <div class="pl-5 text-center sm:pl-7 sm:text-left">
                                <div
                                    class="text-[11px] font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400"
                                >
                                    {{ __('Assigned') }}
                                </div>
                                <div
                                    class="mt-0.5 text-center text-lg font-bold leading-none text-brand-600 dark:text-brand-400 sm:text-xl"
                                >
                                    {{ $project->assigned_tickets_count }}
                                </div>
                            </div>

                            <div class="pl-5 text-center sm:pl-7 sm:text-left">
                                <div
                                    class="text-[11px] uppercase tracking-wider font-semibold {{ $project->unassigned_tickets_count > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-400 dark:text-slate-500' }}"
                                >
                                    {{ __('Unassigned') }}
                                </div>
                                <div
                                    class="text-center text-lg sm:text-xl font-bold {{ $project->unassigned_tickets_count > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-400 dark:text-slate-500' }} mt-0.5 leading-none"
                                >
                                    {{ $project->unassigned_tickets_count }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Far Right: Quick Actions -->
                    <div class="flex shrink-0 items-center justify-end gap-2.5">
                        @if ($project->trashed())
                            @can ('restore', $project)
                                <form
                                    action="{{ route('projects.restore', $project->id) }}"
                                    method="POST"
                                    id="restore-project-{{ $project->id }}"
                                >
                                    @csrf
                                    @method ('PATCH')
                                    <button
                                        type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: '{{ __('Restore Project?') }}',
                                            message: '{{ __('Are you sure you want to restore this workspace?') }}',
                                            confirmText: '{{ __('Restore') }}',
                                            isDanger: false,
                                            form: 'restore-project-{{ $project->id }}'
                                        })"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 shadow-sm transition-all hover:bg-emerald-100 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-900/60"
                                        title="{{ __('Restore Project') }}"
                                    >
                                        <x-heroicon-m-arrow-path
                                            class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                                        />
                                        <span>{{ __('Restore') }}</span>
                                    </button>
                                </form>
                            @endcan
                        @else
                            @can ('toggleClose', $project)
                                <form
                                    action="{{ route('projects.toggle-close', $project) }}"
                                    method="POST"
                                    id="toggle-close-project-{{ $project->id }}"
                                >
                                    @csrf
                                    @method ('PATCH')
                                    <button
                                        type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: '{{ $project->isClosed() ? __('Reopen Project?') : __('Close Project?') }}',
                                            message: '{{ $project->isClosed() ? __('Reopening will allow tickets to be created and updated again.') : __('Closing this project will make it and all its tickets read-only for all users.') }}',
                                            confirmText: '{{ $project->isClosed() ? __('Reopen') : __('Close Project') }}',
                                            isDanger: {{ $project->isClosed() ? 'false' : 'true' }},
                                            form: 'toggle-close-project-{{ $project->id }}'
                                        })"
                                        class="inline-flex items-center justify-center p-2.5 rounded-xl {{ $project->isClosed() ? 'text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 hover:bg-amber-100 dark:hover:bg-amber-900/60 border border-amber-200 dark:border-amber-800/50' : 'text-gray-500 dark:text-slate-400 bg-white dark:bg-slate-800 hover:text-gray-900 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-slate-700 border border-gray-200/90 dark:border-slate-700 hover:border-gray-300 dark:hover:border-slate-600' }} shadow-sm transition-all"
                                        title="{{ $project->isClosed() ? __('Reopen Project') : __('Close Project') }}"
                                    >
                                        @if ($project->isClosed())
                                            <x-heroicon-m-lock-open class="h-5 w-5" />
                                        @else
                                            <x-heroicon-m-lock-closed class="h-5 w-5" />
                                        @endif
                                    </button>
                                </form>
                            @endcan

                            @can ('update', $project)
                                <a
                                    href="{{ route('projects.edit', $project) }}"
                                    class="inline-flex items-center justify-center rounded-xl border border-gray-200/90 bg-white p-2.5 text-gray-500 shadow-sm transition-all hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400 dark:hover:border-slate-600 dark:hover:bg-slate-700 dark:hover:text-white"
                                    title="{{ __('Edit Project') }}"
                                >
                                    <x-heroicon-m-pencil-square class="h-5 w-5" />
                                </a>
                            @endcan

                            <a
                                href="{{ route('projects.show', $project) }}"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-200/90 bg-white p-2.5 text-gray-600 shadow-sm transition-all hover:border-brand-300 hover:bg-brand-50 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400 dark:hover:border-brand-800/50 dark:hover:bg-brand-950/40 dark:hover:text-brand-400"
                                title="{{ __('View Project') }}"
                            >
                                <x-heroicon-m-arrow-up-right class="h-5 w-5" />
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $projects->links() }}</div>
@endif
