<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-center gap-3">
        <a
            href="{{ route('projects.index') }}"
            class="rounded-xl border border-transparent p-2 text-gray-400 transition-all hover:border-gray-200 hover:bg-white hover:text-gray-700 dark:text-slate-400 dark:hover:border-slate-700 dark:hover:bg-slate-800 dark:hover:text-white"
            title="{{ __('Back to Projects') }}"
        >
            <x-heroicon-m-arrow-left class="h-5 w-5" />
        </a>
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $project->name }}</h1>
                @if ($project->isClosed())
                    <span
                        class="inline-flex items-center gap-1 rounded-full border border-gray-300 bg-gray-200 px-2.5 py-0.5 text-xs font-bold text-gray-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
                    >
                        <x-heroicon-m-lock-closed class="h-3.5 w-3.5 text-gray-700 dark:text-slate-300" />
                        <span>{{ __('Closed Workspace (Read-Only)') }}</span>
                    </span>
                @else
                    <span
                        class="inline-flex items-center rounded-full border border-brand-200/60 bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-800/50 dark:bg-brand-950/50 dark:text-brand-300"
                    >
                        {{ __('Workspace') }}
                    </span>
                @endif
            </div>
            <p class="mt-0.5 text-xs font-medium text-gray-400 dark:text-slate-400">
                {{ __('Created') }} {{ $project->created_at->format('M d, Y') }} &bull; {{ $project->created_at->diffForHumans() }}
            </p>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
        @can ('toggleClose', $project)
            <form
                action="{{ route('projects.toggle-close', $project) }}"
                method="POST"
                id="toggle-close-project-header"
            >
                @csrf
                @method ('PATCH')
                <button
                    type="button"
                    @click="$dispatch('open-confirm-modal', {
                        title: '{{ $project->isClosed() ? __('Reopen Project?') : __('Close Project?') }}',
                        message: '{{ $project->isClosed() ? __('Reopening will allow tickets to be created and updated again.') : __('Closing this project will make it and all its tickets read-only for all users.') }}',
                        confirmText: '{{ $project->isClosed() ? __('Reopen Project') : __('Close Project') }}',
                        isDanger: {{ $project->isClosed() ? 'false' : 'true' }},
                        form: 'toggle-close-project-header'
                    })"
                    class="inline-flex items-center gap-x-1.5 px-3.5 py-2 text-sm font-semibold {{ $project->isClosed() ? 'text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 border-amber-200 dark:border-amber-800/50 hover:bg-amber-100 dark:hover:bg-amber-900/60' : 'text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-900 border-gray-200/80 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-800 hover:border-gray-300 dark:hover:border-slate-600' }} border rounded-xl transition-all shadow-xs"
                >
                    @if ($project->isClosed())
                        <x-heroicon-m-lock-open class="h-4 w-4 text-amber-600 dark:text-amber-400" />
                        <span>{{ __('Reopen Project') }}</span>
                    @else
                        <x-heroicon-m-lock-closed class="h-4 w-4 text-gray-500 dark:text-slate-400" />
                        <span>{{ __('Close Project') }}</span>
                    @endif
                </button>
            </form>
        @endcan

        @can ('update', $project)
            <a
                href="{{ route('projects.edit', $project) }}"
                class="shadow-xs inline-flex items-center gap-x-1.5 rounded-xl border border-gray-200/80 bg-white px-3.5 py-2 text-sm font-semibold text-gray-700 transition-all hover:border-gray-300 hover:bg-gray-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-slate-600 dark:hover:bg-slate-800"
            >
                <x-heroicon-m-pencil-square class="h-4 w-4 text-gray-500 dark:text-slate-400" />
                <span>{{ __('Edit Project') }}</span>
            </a>
        @endcan

        @if (!$project->isClosed())
            @can ('create', App\Models\Ticket::class)
                <a
                    href="{{ route('tickets.create', ['project_id' => $project->id]) }}"
                    class="inline-flex items-center gap-x-1.5 rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-brand-500/20 transition-all hover:bg-brand-600"
                >
                    <x-heroicon-m-plus class="h-4 w-4" />
                    <span>{{ __('New Ticket') }}</span>
                </a>
            @endcan
        @endif
    </div>
</div>
