<div class="container mt-14 petal-service-detail">
    <x-navigation.breadcrumb />

    @if($invoice = $service->invoices()->where('status', 'pending')->first())
    <div class="petal-service-alert" role="status">
        <x-ri-error-warning-line class="size-5" />
        <p>{{ __('services.outstanding_invoice') }}</p>
        <a href="{{ route('invoices.show', $invoice) }}" wire:navigate>{{ __('services.view_and_pay') }}</a>
    </div>
    @endif

    <header class="petal-service-header">
        <div>
            <p class="petal-panel__eyebrow">{{ $service->product->name }}</p>
            <h1>{{ $service->label }}</h1>
            <div class="petal-service-header__meta">
                <span class="petal-status petal-status--{{ \Illuminate\Support\Str::slug($service->status) }}">
                    <span></span>{{ ucfirst($service->status) }}
                </span>
                @if ($service->plan->type == 'recurring' && $service->expires_at)
                <span>{{ __('services.renews_on') }} {{ $service->expires_at->format('M j, Y') }}</span>
                @endif
            </div>
        </div>
        <div class="petal-service-header__price">
            <span>{{ __('services.price') }}</span>
            <strong>{{ $service->formattedPrice }}</strong>
            @if($service->plan->type == 'recurring')
            <small>{{ __('services.every_period', [
                'period' => $service->plan->billing_period > 1 ? $service->plan->billing_period : '',
                'unit' => trans_choice(__('services.billing_cycles.' . $service->plan->billing_unit), $service->plan->billing_period)
            ]) }}</small>
            @endif
        </div>
    </header>

    <div class="petal-service-layout">
        <section class="petal-panel">
            <header class="petal-panel__header">
                <div>
                    <p class="petal-panel__eyebrow">Service details</p>
                    <h2>{{ __('services.product_details') }}</h2>
                </div>
                @include('services.partials.label')
            </header>
            <dl class="petal-service-facts">
                <div>
                    <dt>{{ __('services.product') }}</dt>
                    <dd>{{ $service->product->name }}</dd>
                </div>
                <div>
                    <dt>{{ __('services.status') }}</dt>
                    <dd>
                        @if($service->cancellation && $service->status == 'active')
                        <span class="petal-status petal-status--pending"><span></span>{{ __('services.statuses.cancellation_pending') }}</span>
                        @else
                        <span class="petal-status petal-status--{{ \Illuminate\Support\Str::slug($service->status) }}">
                            <span></span>{{ __('services.statuses.' . $service->status) }}
                        </span>
                        @endif
                    </dd>
                </div>
                @if($service->plan->type == 'recurring')
                <div>
                    <dt>{{ __('services.billing_cycle') }}</dt>
                    <dd>{{ __('services.every_period', [
                        'period' => $service->plan->billing_period > 1 ? $service->plan->billing_period : '',
                        'unit' => trans_choice(__('services.billing_cycles.' . $service->plan->billing_unit), $service->plan->billing_period)
                    ]) }}</dd>
                </div>
                @if($service->expires_at)
                <div>
                    <dt>{{ __('services.renews_on') }}</dt>
                    <dd>{{ $service->expires_at->format('M j, Y') }}</dd>
                </div>
                @endif
                @endif
                @foreach ($fields as $field)
                <div>
                    <dt>{{ $field['label'] }}</dt>
                    <dd>{{ $field['text'] }}</dd>
                </div>
                @endforeach
            </dl>
            <div class="petal-service-billing">
                @include('services.partials.billing-agreement')
            </div>
        </section>

        @if($service->cancellable || $service->upgradable || count($buttons) > 0)
        <aside class="petal-panel petal-service-actions">
            <header class="petal-panel__header">
                <div>
                    <p class="petal-panel__eyebrow">Manage</p>
                    <h2>{{ __('services.actions') }}</h2>
                </div>
            </header>
            <div class="petal-service-actions__body">
                @if($service->upgradable)
                <a href="{{ route('services.upgrade', $service->id) }}">
                    <x-button.primary class="h-fit !w-full">
                        <x-ri-arrow-up-circle-line class="size-4" />
                        <span>{{ __('services.upgrade') }}</span>
                    </x-button.primary>
                </a>
                @endif
                @if($service->upgrade()->where('status', 'pending')->exists())
                <div class="petal-service-alert petal-service-alert--compact" role="status">
                    <x-ri-time-line class="size-4" />
                    <span>{{ __('services.upgrade_pending') }}</span>
                </div>
                @endif
                @if($service->cancellable)
                <x-button.danger class="h-fit !w-full" wire:click="$set('showCancel', true)">
                    <span wire:loading.remove wire:target="$set('showCancel', true)">{{ __('services.cancel') }}</span>
                    <x-loading target="$set('showCancel', true)" />
                </x-button.danger>
                @endif
                @if($showCancel)
                <x-modal open="true"
                    title="{{ __('services.cancellation', ['service' => $service->product->name]) }}"
                    width="max-w-3xl">
                    <livewire:services.cancel :service="$service" />
                    <x-slot name="closeTrigger">
                        <div class="flex gap-4">
                            <button wire:click="$set('showCancel', false)" @click="open = false" class="text-primary-100">
                                <x-ri-close-fill class="size-6" />
                            </button>
                        </div>
                    </x-slot>
                </x-modal>
                @endif
                @foreach ($buttons as $button)
                    @if (isset($button['function']))
                    <x-button.primary class="h-fit !w-full" wire:click="goto('{{ $button['function'] }}')">
                        {{ $button['label'] }}
                    </x-button.primary>
                    @else
                    <a href="{{ $button['url'] }}"
                        @if(!empty($button['target'])) target="{{ $button['target'] }}" @endif
                        @if(($button['target'] ?? null) === '_blank') rel="noopener noreferrer" @endif>
                        <x-button.primary class="h-fit !w-full">{{ $button['label'] }}</x-button.primary>
                    </a>
                    @endif
                @endforeach
            </div>
        </aside>
        @endif
    </div>

    @if (count($views) > 0)
    <section class="petal-panel petal-service-control">
        <header class="petal-panel__header">
            <div>
                <p class="petal-panel__eyebrow">Hosting controls</p>
                <h2>{{ __('services.services') }}</h2>
            </div>
            <x-loading target="changeView" />
        </header>
        @if (count($views) > 1)
        <nav class="petal-service-tabs" aria-label="Service management sections">
            @foreach ($views as $view)
            <button type="button" wire:click="changeView('{{ $view['name'] }}')"
                @class(['is-active' => $view['name'] == $currentView])>
                {{ $view['label'] }}
            </button>
            @endforeach
        </nav>
        @endif
        <div wire:loading.remove wire:target="changeView" class="petal-service-control__content">
            {!! $extensionView !!}
        </div>
    </section>
    @endif
</div>
