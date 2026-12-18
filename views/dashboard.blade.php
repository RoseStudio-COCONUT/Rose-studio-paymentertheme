@php
    $account = Auth::user();
    $activeServices = $account->services()->where('status', 'active')->count();
    $pendingInvoices = $account->invoices()->where('status', 'pending')->count();
    $openTickets = config('settings.tickets_disabled', false)
        ? 0
        : $account->tickets()->where('status', '!=', 'closed')->count();
    $recentServices = $account->services()->with('product')->latest()->limit(5)->get();
    $recentInvoices = $account->invoices()->latest()->limit(5)->get();
@endphp

<div class="container mt-14 petal-dashboard">
    <div class="petal-dashboard__layout">
        <div class="petal-dashboard__main">
            <header class="petal-dashboard__welcome">
                <div>
                    <p class="petal-eyebrow">{{ theme('brand_name', 'Petal Cloud') }} / Overview</p>
                    <h1>Welcome back, {{ $account->name }}.</h1>
                    <p>{{ __('dashboard.dashboard_description') }}</p>
                </div>
                <a href="{{ route('home') }}" wire:navigate class="petal-dashboard__browse">
                    <x-ri-add-line class="size-4" />
                    Browse the shop
                </a>
            </header>

            <section class="petal-dashboard__stats" aria-label="Account overview">
                <a href="{{ route('services') }}" wire:navigate class="petal-dashboard-stat">
                    <span class="petal-dashboard-stat__icon"><x-ri-server-line class="size-5" /></span>
                    <span class="petal-dashboard-stat__label">{{ __('dashboard.active_services') }}</span>
                    <span class="petal-dashboard-stat__value">{{ $activeServices }}</span>
                    <span class="petal-dashboard-stat__hint">View your services</span>
                    <x-ri-arrow-right-line class="size-4 petal-dashboard-stat__arrow" aria-hidden="true" />
                </a>
                <a href="{{ route('invoices') }}" wire:navigate class="petal-dashboard-stat">
                    <span class="petal-dashboard-stat__icon petal-dashboard-stat__icon--purple"><x-ri-receipt-line class="size-5" /></span>
                    <span class="petal-dashboard-stat__label">{{ __('dashboard.unpaid_invoices') }}</span>
                    <span class="petal-dashboard-stat__value">{{ $pendingInvoices }}</span>
                    <span class="petal-dashboard-stat__hint">Review your billing</span>
                    <x-ri-arrow-right-line class="size-4 petal-dashboard-stat__arrow" aria-hidden="true" />
                </a>
                @if (!config('settings.tickets_disabled', false))
                <a href="{{ route('tickets') }}" wire:navigate class="petal-dashboard-stat">
                    <span class="petal-dashboard-stat__icon petal-dashboard-stat__icon--green"><x-ri-customer-service-2-line class="size-5" /></span>
                    <span class="petal-dashboard-stat__label">{{ __('dashboard.open_tickets') }}</span>
                    <span class="petal-dashboard-stat__value">{{ $openTickets }}</span>
                    <span class="petal-dashboard-stat__hint">See support conversations</span>
                    <x-ri-arrow-right-line class="size-4 petal-dashboard-stat__arrow" aria-hidden="true" />
                </a>
                @endif
            </section>

            <nav class="petal-dashboard__shortcuts" aria-label="Quick access">
                <span>Quick access</span>
                <a href="{{ route('services') }}" wire:navigate><x-ri-server-line class="size-4" /> Services</a>
                <a href="{{ route('invoices') }}" wire:navigate><x-ri-bill-line class="size-4" /> Invoices</a>
                @if (!config('settings.tickets_disabled', false))
                <a href="{{ route('tickets.create') }}" wire:navigate><x-ri-chat-new-line class="size-4" /> Open a ticket</a>
                @endif
                <a href="{{ route('account') }}" wire:navigate><x-ri-user-settings-line class="size-4" /> Account settings</a>
            </nav>

            <div class="petal-dashboard__columns">
                <section class="petal-panel petal-dashboard__recent">
                    <header class="petal-panel__header">
                        <div>
                            <p class="petal-panel__eyebrow">Your hosting</p>
                            <h2>Recent services</h2>
                        </div>
                        <a href="{{ route('services') }}" wire:navigate class="petal-text-link">
                            View all <x-ri-arrow-right-line class="size-4" />
                        </a>
                    </header>

                    @if ($recentServices->isNotEmpty())
                    <div class="petal-table-wrap">
                        <table class="petal-data-table">
                            <thead>
                                <tr>
                                    <th scope="col">Service</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Renewal</th>
                                    <th scope="col"><span class="sr-only">Manage</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentServices as $service)
                                <tr>
                                    <td>
                                        <a href="{{ route('services.show', $service) }}" wire:navigate class="petal-table__primary">
                                            {{ $service->label }}
                                        </a>
                                        <span class="petal-table__secondary">{{ $service->product->name }}</span>
                                    </td>
                                    <td>
                                        <span class="petal-status petal-status--{{ \Illuminate\Support\Str::slug($service->status) }}">
                                            <span></span>{{ ucfirst($service->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($service->expires_at)
                                        {{ $service->expires_at->format('M j, Y') }}
                                        @else
                                        <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('services.show', $service) }}" wire:navigate class="petal-table__action">
                                            Manage <x-ri-arrow-right-line class="size-4" />
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="petal-panel__empty">
                        <span class="petal-panel__empty-icon"><x-ri-server-line class="size-5" /></span>
                        <div>
                            <h3>No services yet</h3>
                            <p>Your hosting services will appear here after you place an order.</p>
                        </div>
                        <a href="{{ route('home') }}" wire:navigate class="petal-text-link">Browse plans <x-ri-arrow-right-line class="size-4" /></a>
                    </div>
                    @endif
                </section>

                <section class="petal-panel petal-dashboard__recent">
                    <header class="petal-panel__header">
                        <div>
                            <p class="petal-panel__eyebrow">Billing</p>
                            <h2>Recent invoices</h2>
                        </div>
                        <a href="{{ route('invoices') }}" wire:navigate class="petal-text-link">
                            View all <x-ri-arrow-right-line class="size-4" />
                        </a>
                    </header>

                    @if ($recentInvoices->isNotEmpty())
                    <div class="petal-table-wrap">
                        <table class="petal-data-table">
                            <thead>
                                <tr>
                                    <th scope="col">Invoice</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col"><span class="sr-only">View</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentInvoices as $invoice)
                                <tr>
                                    <td>
                                        <a href="{{ route('invoices.show', $invoice) }}" wire:navigate class="petal-table__primary">
                                            {{ !$invoice->number && config('settings.invoice_proforma', false) ? __('invoices.proforma_invoice', ['id' => $invoice->id]) : __('invoices.invoice', ['id' => $invoice->number]) }}
                                        </a>
                                        <span class="petal-table__secondary">{{ $invoice->created_at->format('M j, Y') }}</span>
                                    </td>
                                    <td class="petal-table__amount">{{ $invoice->formattedTotal }}</td>
                                    <td>
                                        <span class="petal-status petal-status--{{ \Illuminate\Support\Str::slug($invoice->status) }}">
                                            <span></span>{{ ucfirst($invoice->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('invoices.show', $invoice) }}" wire:navigate class="petal-table__action">
                                            View <x-ri-arrow-right-line class="size-4" />
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="petal-panel__empty">
                        <span class="petal-panel__empty-icon petal-panel__empty-icon--purple"><x-ri-receipt-line class="size-5" /></span>
                        <div>
                            <h3>No invoices yet</h3>
                            <p>Your invoices will appear here when they are issued.</p>
                        </div>
                        <a href="{{ route('invoices') }}" wire:navigate class="petal-text-link">Billing history <x-ri-arrow-right-line class="size-4" /></a>
                    </div>
                    @endif
                </section>
            </div>

            @if (!config('settings.tickets_disabled', false))
            <section class="petal-panel petal-dashboard__tickets">
                <header class="petal-panel__header">
                    <div>
                        <p class="petal-panel__eyebrow">Customer care</p>
                        <h2>Support tickets</h2>
                    </div>
                    <a href="{{ route('tickets') }}" wire:navigate class="petal-text-link">
                        View all <x-ri-arrow-right-line class="size-4" />
                    </a>
                </header>
                <livewire:tickets.widget />
            </section>
            @endif
        </div>

        <aside class="petal-panel petal-profile-card" aria-label="Account information">
            <header class="petal-panel__header">
                <div>
                    <p class="petal-panel__eyebrow">{{ theme('brand_name', 'Petal Cloud') }}</p>
                    <h2>Contact information</h2>
                </div>
            </header>
            <div class="petal-profile-card__identity">
                <img src="{{ $account->avatar }}" alt="" class="petal-profile-card__avatar">
                <div>
                    <h3>{{ $account->name }}</h3>
                    <p>Account holder</p>
                </div>
            </div>
            <dl class="petal-profile-card__details">
                <div>
                    <dt><x-ri-mail-line class="size-4" aria-hidden="true" /> Email</dt>
                    <dd>{{ $account->email }}</dd>
                </div>
                @if ($account->created_at)
                <div>
                    <dt><x-ri-calendar-line class="size-4" aria-hidden="true" /> Member since</dt>
                    <dd>{{ $account->created_at->format('F j, Y') }}</dd>
                </div>
                @endif
            </dl>
            <a href="{{ route('account') }}" wire:navigate class="petal-profile-card__action">
                <x-ri-user-settings-line class="size-4" />
                Account settings
                <x-ri-arrow-right-line class="size-4" />
            </a>
        </aside>
    </div>

    {!! hook('pages.dashboard') !!}
</div>
