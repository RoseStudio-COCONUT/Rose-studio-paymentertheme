@php
    $account = Auth::user();
    $activeServices = $account->services()->where('status', 'active')->count();
    $pendingInvoices = $account->invoices()->where('status', 'pending')->count();
    $openTickets = config('settings.tickets_disabled', false)
        ? 0
        : $account->tickets()->where('status', '!=', 'closed')->count();
@endphp

<div class="container mt-14 petal-dashboard">
    <header class="petal-dashboard__welcome">
        <div>
            <p class="petal-eyebrow">{{ theme('brand_name', 'Petal Cloud') }} client area</p>
            <h1>Welcome back, {{ $account->name }}.</h1>
            <p>{{ __('dashboard.dashboard_description') }}</p>
        </div>
        <a href="{{ route('home') }}" wire:navigate class="petal-dashboard__browse">
            <x-ri-add-line class="size-4" />
            Explore hosting
        </a>
    </header>

    <section class="petal-dashboard__stats" aria-label="Account overview">
        <a href="{{ route('services') }}" wire:navigate class="petal-dashboard-stat">
            <span class="petal-dashboard-stat__icon"><x-ri-server-line class="size-5" /></span>
            <span class="petal-dashboard-stat__label">{{ __('dashboard.active_services') }}</span>
            <span class="petal-dashboard-stat__value">{{ $activeServices }}</span>
            <x-ri-arrow-right-line class="size-4 petal-dashboard-stat__arrow" aria-hidden="true" />
        </a>
        <a href="{{ route('invoices') }}" wire:navigate class="petal-dashboard-stat">
            <span class="petal-dashboard-stat__icon petal-dashboard-stat__icon--purple"><x-ri-receipt-line class="size-5" /></span>
            <span class="petal-dashboard-stat__label">{{ __('dashboard.unpaid_invoices') }}</span>
            <span class="petal-dashboard-stat__value">{{ $pendingInvoices }}</span>
            <x-ri-arrow-right-line class="size-4 petal-dashboard-stat__arrow" aria-hidden="true" />
        </a>
        @if (!config('settings.tickets_disabled', false))
        <a href="{{ route('tickets') }}" wire:navigate class="petal-dashboard-stat">
            <span class="petal-dashboard-stat__icon petal-dashboard-stat__icon--green"><x-ri-customer-service-2-line class="size-5" /></span>
            <span class="petal-dashboard-stat__label">{{ __('dashboard.open_tickets') }}</span>
            <span class="petal-dashboard-stat__value">{{ $openTickets }}</span>
            <x-ri-arrow-right-line class="size-4 petal-dashboard-stat__arrow" aria-hidden="true" />
        </a>
        @endif
    </section>

    <nav class="petal-dashboard__shortcuts" aria-label="Quick actions">
        <span>Quick access</span>
        <a href="{{ route('services') }}" wire:navigate><x-ri-server-line class="size-4" /> Services</a>
        <a href="{{ route('invoices') }}" wire:navigate><x-ri-bill-line class="size-4" /> Billing</a>
        @if (!config('settings.tickets_disabled', false))
        <a href="{{ route('tickets.create') }}" wire:navigate><x-ri-chat-new-line class="size-4" /> New support ticket</a>
        @endif
        <a href="{{ route('account') }}" wire:navigate><x-ri-user-settings-line class="size-4" /> Account settings</a>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mt-8 items-start petal-dashboard__content">
        <div class="grid gap-8 items-start">
            <section>
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="bg-background-secondary border border-neutral p-2 rounded-lg">
                            <x-ri-archive-stack-fill class="size-5" />
                        </div>
                        <h2 class="text-xl font-semibold">{{ __('dashboard.active_services') }}</h2>
                    </div>
                    <span class="bg-primary flex items-center justify-center font-semibold rounded-md size-5 text-sm text-white">
                        {{ $activeServices }}
                    </span>
                </div>
                <div class="space-y-4">
                    <livewire:services.widget status="active" />
                </div>
                <x-navigation.link class="bg-background-secondary hover:bg-background-secondary/80 border border-neutral flex items-center justify-center rounded-lg"
                    :href="route('services')">
                    {{ __('dashboard.view_all') }}
                    <x-ri-arrow-right-fill class="size-5" />
                </x-navigation.link>
            </section>

            @if (!config('settings.tickets_disabled', false))
            <section>
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="bg-background-secondary border border-neutral p-2 rounded-lg">
                            <x-ri-customer-service-fill class="size-5" />
                        </div>
                        <h2 class="text-xl font-semibold">{{ __('dashboard.open_tickets') }}</h2>
                        <a href="{{ route('tickets.create') }}" wire:navigate aria-label="Create support ticket">
                            <x-ri-add-fill class="size-5 h-5" />
                        </a>
                    </div>
                    <span class="bg-primary flex items-center justify-center font-semibold rounded-md size-5 text-sm text-white">
                        {{ $openTickets }}
                    </span>
                </div>
                <div class="space-y-4">
                    <livewire:tickets.widget />
                </div>
                <x-navigation.link class="bg-background-secondary hover:bg-background-secondary/80 border border-neutral flex items-center justify-center rounded-lg"
                    :href="route('tickets')">
                    {{ __('dashboard.view_all') }}
                    <x-ri-arrow-right-fill class="size-5 h-5" />
                </x-navigation.link>
            </section>
            @endif
        </div>

        <div class="grid gap-8 items-start">
            <section>
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="bg-background-secondary border border-neutral p-2 rounded-lg">
                            <x-ri-receipt-fill class="size-5" />
                        </div>
                        <h2 class="text-xl font-semibold">{{ __('dashboard.unpaid_invoices') }}</h2>
                    </div>
                    <span class="bg-primary flex items-center justify-center font-semibold rounded-md size-5 text-sm text-white">
                        {{ $pendingInvoices }}
                    </span>
                </div>
                <div class="space-y-4">
                    <livewire:invoices.widget :limit="3" />
                </div>
                <x-navigation.link class="bg-background-secondary hover:bg-background-secondary/80 border border-neutral flex items-center justify-center rounded-lg"
                    :href="route('invoices')">
                    {{ __('dashboard.view_all') }}
                    <x-ri-arrow-right-fill class="size-5 h-5" />
                </x-navigation.link>
            </section>
            {!! hook('pages.dashboard') !!}
        </div>
    </div>
</div>
