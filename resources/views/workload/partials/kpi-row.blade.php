<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
    <x-ui.kpi-card
        :title="__('Active Workload')"
        :value="$totalActiveTickets"
        :subtitle="__('Across active projects')"
        :href="route('tickets.index')"
        color="brand"
    >
        <x-slot name="icon">
            <x-heroicon-o-ticket class="h-6 w-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Assigned Tickets')"
        :value="$totalAssignedTickets"
        :subtitle="__('Distributed across team')"
        color="indigo"
    >
        <x-slot name="icon">
            <x-heroicon-o-user-group class="h-6 w-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Unassigned Tickets')"
        :value="$totalUnassignedTickets"
        :subtitle="__('Requires assignment')"
        :href="route('tickets.index', ['assigned_to_id' => 'unassigned'])"
        color="amber"
    >
        <x-slot name="icon">
            <x-heroicon-o-question-mark-circle class="h-6 w-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Heaviest Load')"
        :value="$heaviestUser ? $heaviestUser->name : 'N/A'"
        :subtitle="$heaviestUser ? $heaviestUser->active_tickets_count . ' ' . __('active tickets') : __('0 tickets')"
        color="purple"
        value-class="text-2xl truncate"
    >
        <x-slot name="icon">
            <x-heroicon-o-fire class="h-6 w-6" />
        </x-slot>
    </x-ui.kpi-card>
</div>
