<div class="container mt-14 petal-account-page">
    <x-navigation.breadcrumb />
    <header class="petal-page-heading">
        <div>
            <p class="petal-panel__eyebrow">{{ theme('brand_name', 'Petal Cloud') }} / Account</p>
            <h1>{{ __('services.services') }}</h1>
            <p>View your services, renewal dates, and current status.</p>
        </div>
        <a href="{{ route('home') }}" wire:navigate class="petal-dashboard__browse">
            <x-ri-add-line class="size-4" /> Browse hosting
        </a>
    </header>

    <section class="petal-panel">
        @forelse ($services as $service)
        @if ($loop->first)
        <div class="petal-table-wrap">
            <table class="petal-data-table petal-account-table">
                <thead>
                    <tr>
                        <th scope="col">Service</th>
                        <th scope="col">{{ __('services.status') }}</th>
                        <th scope="col">{{ __('services.price') }}</th>
                        <th scope="col">{{ __('services.renews_on') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('services.actions') }}</span></th>
                    </tr>
                </thead>
                <tbody>
        @endif
                    <tr>
                        <td>
                            <a href="{{ route('services.show', $service) }}" wire:navigate class="petal-table__primary">
                                {{ $service->label }}
                            </a>
                            <span class="petal-table__secondary">{{ $service->product->name }}</span>
                        </td>
                        <td>
                            @if($service->cancellation && $service->status == 'active')
                            <span class="petal-status petal-status--pending"><span></span>{{ __('services.statuses.cancellation_pending') }}</span>
                            @else
                            <span class="petal-status petal-status--{{ \Illuminate\Support\Str::slug($service->status) }}">
                                <span></span>{{ __('services.statuses.' . $service->status) }}
                            </span>
                            @endif
                        </td>
                        <td class="petal-table__amount">{{ $service->formattedPrice }}</td>
                        <td>
                            @if($service->expires_at && $service->expires_at > now())
                            <x-tooltip :message="$service->expires_at->format('M j, Y')">
                                {{ $service->expires_at->longAbsoluteDiffForHumans() }}
                            </x-tooltip>
                            @elseif($service->expires_at)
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
        @if ($loop->last)
                </tbody>
            </table>
        </div>
        @endif
        @empty
        <div class="petal-panel__empty petal-account-empty">
            <span class="petal-panel__empty-icon"><x-ri-server-line class="size-5" /></span>
            <div>
                <h3>{{ __('services.no_services') }}</h3>
                <p>When you order hosting, your services will be listed here.</p>
            </div>
            <a href="{{ route('home') }}" wire:navigate class="petal-text-link">Browse hosting <x-ri-arrow-right-line class="size-4" /></a>
        </div>
        @endforelse
    </section>

    <div class="petal-pagination">{{ $services->links() }}</div>
</div>
