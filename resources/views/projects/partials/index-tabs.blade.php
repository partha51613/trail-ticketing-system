@php
    $projectTabs = [
        'active' => [
            'url' => route('projects.index'),
            'label' => __('Active Projects'),
            'count' => $activeCount,
            'icon' => 'heroicon-m-folder',
            'active_icon' => 'text-brand-600 dark:text-brand-400',
            'active_badge' => 'bg-brand-50 dark:bg-brand-950/60 text-brand-700 dark:text-brand-300',
        ],
        'closed' => [
            'url' => route('projects.index', ['tab' => 'closed']),
            'label' => __('Closed'),
            'count' => $closedCount,
            'icon' => 'heroicon-m-lock-closed',
            'active_icon' => 'text-gray-700 dark:text-slate-200',
            'active_badge' => 'bg-gray-200 dark:bg-slate-600 text-gray-800 dark:text-white',
        ],
        'deleted' => [
            'url' => route('projects.index', ['tab' => 'deleted']),
            'label' => __('Deleted'),
            'count' => $deletedCount,
            'icon' => 'heroicon-m-trash',
            'active_icon' => 'text-rose-600 dark:text-rose-400',
            'active_badge' => 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300',
        ],
    ];
@endphp

<div class="flex flex-col justify-between gap-4 pb-1 sm:flex-row sm:items-center">
    <div class="inline-flex items-center rounded-xl bg-gray-100 p-1 text-xs font-semibold dark:bg-slate-800/80">
        @foreach ($projectTabs as $key => $item)
            @php $isActive = $tab === $key; @endphp
            <a
                href="{{ $item['url'] }}"
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg transition-all {{ $isActive ? 'bg-white dark:bg-slate-700/80 text-gray-900 dark:text-white shadow-sm font-bold' : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white' }}"
            >
                <x-dynamic-component
                    :component="$item['icon']"
                    class="w-4 h-4 {{ $isActive ? $item['active_icon'] : 'text-gray-400 dark:text-slate-500' }}"
                />
                <span>{{ $item['label'] }}</span>
                <span
                    class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $isActive ? $item['active_badge'] : 'bg-gray-200/70 dark:bg-slate-700 text-gray-600 dark:text-slate-300' }}"
                >
                    {{ $item['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <span class="text-xs font-medium text-gray-500 dark:text-slate-400">
        {{ __('Showing') }} <strong class="text-gray-800 dark:text-slate-200">{{ $projects->total() }}</strong>
        @if ($tab === 'deleted')
            {{ __('deleted workspaces') }}
        @elseif ($tab === 'closed')
            {{ __('closed workspaces') }}
        @else
            {{ __('active workspaces') }}
        @endif
    </span>
</div>
