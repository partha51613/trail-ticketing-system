<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
    <x-ui.kpi-card
        :title="__('Total Projects')"
        :value="$stats['total_projects']"
        color="brand">
        <x-slot name="icon">
            <x-heroicon-o-folder class="w-6 h-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Total Tickets')"
        :value="$stats['total_tickets']"
        color="slate">
        <x-slot name="icon">
            <x-heroicon-o-ticket class="w-6 h-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Assigned')"
        :value="$stats['assigned_tickets']"
        color="brand">
        <x-slot name="icon">
            <x-heroicon-o-user-group class="w-6 h-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Unassigned')"
        :value="$stats['unassigned_tickets']"
        :color="$stats['unassigned_tickets'] > 0 ? 'red' : 'slate'">
        <x-slot name="icon">
            <x-heroicon-o-exclamation-circle class="w-6 h-6" />
        </x-slot>
    </x-ui.kpi-card>
</div>
