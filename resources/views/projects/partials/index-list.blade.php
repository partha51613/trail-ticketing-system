@if ($projects->isEmpty())
    <div class="card border-dashed border-gray-300 dark:border-slate-700 p-12 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-brand-50 dark:bg-brand-950/40 text-brand-500 dark:text-brand-400 mb-4 border border-transparent dark:border-brand-800/30">
            <x-heroicon-o-folder class="w-6 h-6" />
        </div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('No projects found') }}</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-slate-400 max-w-sm mx-auto">
            {{ __('Get started by creating your first workspace and assigning managers.') }}
        </p>
        @can('create', App\Models\Project::class)
            <div class="mt-6">
                <a href="{{ route('projects.create') }}" class="btn-primary py-2.5">
                    <x-heroicon-m-plus class="w-4 h-4" />
                    <span>{{ __('Create Project') }}</span>
                </a>
            </div>
        @endcan
    </div>
@else
    <div class="space-y-4">
        @foreach ($projects as $project)
            <div class="group card hover:border-brand-200 dark:hover:border-brand-700/60 hover:shadow-md transition-all duration-200 p-6 sm:p-7">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                    <!-- Left: Project Details & Managers -->
                    <div class="flex items-start gap-4 min-w-0 flex-1">
                        <div class="w-12 h-12 rounded-2xl bg-brand-50 dark:bg-brand-950/40 border border-brand-100 dark:border-brand-800/50 text-brand-600 dark:text-brand-400 flex items-center justify-center font-bold text-lg shrink-0 shadow-sm">
                            {{ strtoupper(substr($project->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex items-center gap-3 flex-wrap">
                                <a href="{{ route('projects.show', $project) }}"
                                    class="text-lg font-semibold text-gray-900 dark:text-white hover:text-brand-600 dark:hover:text-brand-400 transition-colors">
                                    {{ $project->name }}
                                </a>
                                <span class="text-xs text-gray-400 dark:text-slate-500 font-medium">
                                    {{ __('Added') }} {{ $project->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 dark:text-slate-400 line-clamp-2 leading-relaxed max-w-2xl">
                                {{ $project->description ?: __('No project description provided.') }}
                            </p>

                            <!-- Assigned Managers -->
                            <div class="flex items-center gap-2 pt-2">
                                <span class="text-xs font-medium text-gray-400 dark:text-slate-500 uppercase tracking-wider">
                                    {{ __('Managers:') }}
                                </span>
                                @if ($project->managers->isEmpty())
                                    <span class="text-xs text-gray-400 dark:text-slate-500 italic">{{ __('None assigned') }}</span>
                                @else
                                    <div class="flex items-center -space-x-1.5 overflow-hidden">
                                        @foreach ($project->managers->take(4) as $manager)
                                            <x-ui.avatar :name="$manager->name" size="lg" class="w-7 h-7 ring-2 ring-white dark:ring-slate-900" />
                                        @endforeach
                                    </div>
                                    <span class="text-xs text-gray-600 dark:text-slate-300 font-medium ml-1">
                                        {{ $project->managers->pluck('name')->join(', ') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Center/Right: Ticket Distribution Summary -->
                    <div class="bg-gray-50/70 dark:bg-slate-850/70 border border-gray-100 dark:border-slate-800 rounded-xl px-5 py-2.5 sm:px-6 shrink-0 flex flex-col justify-center gap-2">
                        <div class="flex items-center justify-between sm:justify-start gap-5 sm:gap-7 divide-x divide-gray-200/70 dark:divide-slate-800">
                            <div class="text-center sm:text-left pr-1 sm:pr-0">
                                <div class="text-[11px] uppercase tracking-wider font-semibold text-gray-400 dark:text-slate-400">{{ __('Total') }}</div>
                                <div class="text-center text-lg sm:text-xl font-bold text-gray-900 dark:text-white mt-0.5 leading-none">{{ $project->total_tickets_count }}</div>
                            </div>

                            <div class="text-center sm:text-left pl-5 sm:pl-7">
                                <div class="text-[11px] uppercase tracking-wider font-semibold text-brand-600 dark:text-brand-400">{{ __('Assigned') }}</div>
                                <div class="text-center text-lg sm:text-xl font-bold text-brand-600 dark:text-brand-400 mt-0.5 leading-none">{{ $project->assigned_tickets_count }}</div>
                            </div>

                            <div class="text-center sm:text-left pl-5 sm:pl-7">
                                <div class="text-[11px] uppercase tracking-wider font-semibold {{ $project->unassigned_tickets_count > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-400 dark:text-slate-500' }}">
                                    {{ __('Unassigned') }}
                                </div>
                                <div class="text-center text-lg sm:text-xl font-bold {{ $project->unassigned_tickets_count > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-400 dark:text-slate-500' }} mt-0.5 leading-none">
                                    {{ $project->unassigned_tickets_count }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Far Right: Quick Actions -->
                    <div class="flex items-center justify-end gap-2.5 shrink-0">
                        @if ($project->trashed())
                            @can('restore', $project)
                                <form action="{{ route('projects.restore', $project->id) }}" method="POST" id="restore-project-{{ $project->id }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: '{{ __('Restore Project?') }}',
                                            message: '{{ __('Are you sure you want to restore this workspace?') }}',
                                            confirmText: '{{ __('Restore') }}',
                                            isDanger: false,
                                            form: 'restore-project-{{ $project->id }}'
                                        })"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/40 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 border border-emerald-200 dark:border-emerald-800/50 rounded-xl transition-all shadow-sm"
                                        title="{{ __('Restore Project') }}">
                                        <x-heroicon-m-arrow-path class="w-4 h-4 text-emerald-600 dark:text-emerald-400" />
                                        <span>{{ __('Restore') }}</span>
                                    </button>
                                </form>
                            @endcan
                        @else
                            @can('toggleClose', $project)
                                <form action="{{ route('projects.toggle-close', $project) }}" method="POST" id="toggle-close-project-{{ $project->id }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: '{{ $project->isClosed() ? __('Reopen Project?') : __('Close Project?') }}',
                                            message: '{{ $project->isClosed() ? __('Reopening will allow tickets to be created and updated again.') : __('Closing this project will make it and all its tickets read-only for all users.') }}',
                                            confirmText: '{{ $project->isClosed() ? __('Reopen') : __('Close Project') }}',
                                            isDanger: {{ $project->isClosed() ? 'false' : 'true' }},
                                            form: 'toggle-close-project-{{ $project->id }}'
                                        })"
                                        class="inline-flex items-center justify-center p-2.5 rounded-xl {{ $project->isClosed() ? 'text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 hover:bg-amber-100 dark:hover:bg-amber-900/60 border border-amber-200 dark:border-amber-800/50' : 'text-gray-500 dark:text-slate-400 bg-white dark:bg-slate-800 hover:text-gray-900 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-slate-700 border border-gray-200/90 dark:border-slate-700 hover:border-gray-300 dark:hover:border-slate-600' }} shadow-sm transition-all"
                                        title="{{ $project->isClosed() ? __('Reopen Project') : __('Close Project') }}">
                                        @if ($project->isClosed())
                                            <x-heroicon-m-lock-open class="w-5 h-5" />
                                        @else
                                            <x-heroicon-m-lock-closed class="w-5 h-5" />
                                        @endif
                                    </button>
                                </form>
                            @endcan

                            @can('update', $project)
                                <a href="{{ route('projects.edit', $project) }}"
                                    class="inline-flex items-center justify-center p-2.5 rounded-xl text-gray-500 dark:text-slate-400 bg-white dark:bg-slate-800 hover:text-gray-900 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-slate-700 border border-gray-200/90 dark:border-slate-700 hover:border-gray-300 dark:hover:border-slate-600 shadow-sm transition-all"
                                    title="{{ __('Edit Project') }}">
                                    <x-heroicon-m-pencil-square class="w-5 h-5" />
                                </a>
                            @endcan

                            <a href="{{ route('projects.show', $project) }}"
                                class="inline-flex items-center justify-center p-2.5 rounded-xl text-gray-600 dark:text-slate-400 bg-white dark:bg-slate-800 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-950/40 border border-gray-200/90 dark:border-slate-700 hover:border-brand-300 dark:hover:border-brand-800/50 shadow-sm transition-all"
                                title="{{ __('View Project') }}">
                                <x-heroicon-m-arrow-up-right class="w-5 h-5" />
                            </a>
                        @endif
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $projects->links() }}
    </div>
@endif
