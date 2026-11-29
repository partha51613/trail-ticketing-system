<div class="flex items-center gap-3">
    <form method="GET" action="{{ route('workload.index') }}" class="flex items-center">
        <select name="project_id" onchange="this.form.submit()" class="select-field py-2 text-xs font-semibold">
            <option value="">{{ __('All Projects (Global)') }}</option>
            @foreach ($projects as $proj)
                <option value="{{ $proj->id }}" @selected (request('project_id') == $proj->id)>
                    {{ $proj->name }} ({{ $proj->code }})
                </option>
            @endforeach
        </select>
    </form>

    <span
        class="hidden items-center gap-1.5 rounded-xl border border-brand-200/60 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 dark:border-brand-800/50 dark:bg-brand-950/40 dark:text-brand-300 sm:inline-flex"
    >
        <span class="h-2 w-2 animate-pulse rounded-full bg-brand-500"></span>
        {{ __('Live Workload Tracking') }}
    </span>
</div>
