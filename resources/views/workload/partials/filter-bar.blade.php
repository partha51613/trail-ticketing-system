<div class="flex items-center gap-3">
    <form method="GET" action="{{ route('workload.index') }}" class="flex items-center">
        <select name="project_id" onchange="this.form.submit()" class="select-field py-2 text-xs font-semibold">
            <option value="">{{ __('All Projects (Global)') }}</option>
            @foreach ($projects as $proj)
                <option value="{{ $proj->id }}" @selected(request('project_id') == $proj->id)>
                    {{ $proj->name }} ({{ $proj->code }})
                </option>
            @endforeach
        </select>
    </form>

    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-brand-50 dark:bg-brand-950/40 text-brand-700 dark:text-brand-300 border border-brand-200/60 dark:border-brand-800/50">
        <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
        {{ __('Live Workload Tracking') }}
    </span>
</div>
