<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
    <x-ui.kpi-card
        :title="__('Assigned to Me')"
        :value="$assignedCount"
        :subtitle="__('Open tickets')"
        :href="route('tickets.assigned-to-me')"
        color="indigo"
    >
        <x-slot name="icon">
            <x-heroicon-o-user class="h-6 w-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Urgent & High')"
        :value="$urgentCount"
        :subtitle="__('Needs swift resolution')"
        color="red"
    >
        <x-slot name="icon">
            <x-heroicon-o-exclamation-triangle class="h-6 w-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Created By Me')"
        :value="$createdCount"
        :subtitle="__('Reported issues')"
        :href="route('tickets.created-by-me')"
        color="emerald"
    >
        <x-slot name="icon">
            <x-heroicon-o-document-text class="h-6 w-6" />
        </x-slot>
    </x-ui.kpi-card>

    <x-ui.kpi-card
        :title="__('Watched')"
        :value="$watchedCount"
        :subtitle="__('Subscribed tickets')"
        :href="route('tickets.watched')"
        color="purple"
    >
        <x-slot name="icon">
            <x-heroicon-o-eye class="h-6 w-6" />
        </x-slot>
    </x-ui.kpi-card>
</div>
