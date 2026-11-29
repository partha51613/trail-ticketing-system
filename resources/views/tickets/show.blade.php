<x-app-layout>
    <x-slot name="header">
        @include ('tickets.partials.header')
    </x-slot>

    <div
        class="min-h-screen bg-gray-50/60 py-8 dark:bg-slate-950"
        x-data="ticketLightbox()"
        @keydown.escape.window="closeLightbox()"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-6 sm:gap-8 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-2">
                    @include ('tickets.partials.description')
                    @include ('tickets.partials.timeline')
                </div>

                @include ('tickets.partials.sidebar')
            </div>
        </div>

        @include ('tickets.partials.lightbox')
    </div>
</x-app-layout>
