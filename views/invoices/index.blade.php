<div class="container mt-14 petal-account-page">
    <x-navigation.breadcrumb />
    <header class="petal-page-heading">
        <div>
            <p class="petal-panel__eyebrow">{{ theme('brand_name', 'Petal Cloud') }} / Account</p>
            <h1>{{ __('invoices.invoices') }}</h1>
            <p>Review invoice totals, due dates, and payment status.</p>
        </div>
    </header>

    <section class="petal-panel">
        @forelse ($invoices as $invoice)
        @if ($loop->first)
        <div class="petal-table-wrap">
            <table class="petal-data-table petal-account-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('invoices.invoice') }}</th>
                        <th scope="col">{{ __('invoices.invoice_date') }}</th>
                        <th scope="col">{{ __('invoices.due_date') }}</th>
                        <th scope="col">{{ __('invoices.total') }}</th>
                        <th scope="col">{{ __('invoices.status') }}</th>
                        <th scope="col"><span class="sr-only">{{ __('common.button.view') }}</span></th>
                    </tr>
                </thead>
                <tbody>
        @endif
                    <tr>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" wire:navigate class="petal-table__primary">
                                {{ !$invoice->number && config('settings.invoice_proforma', false) ? __('invoices.proforma_invoice', ['id' => $invoice->id]) : __('invoices.invoice', ['id' => $invoice->number]) }}
                            </a>
                        </td>
                        <td>{{ $invoice->created_at->format('M j, Y') }}</td>
                        <td>
                            @if ($invoice->due_at)
                            {{ $invoice->due_at->format('M j, Y') }}
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="petal-table__amount">{{ $invoice->formattedTotal }}</td>
                        <td>
                            <span class="petal-status petal-status--{{ \Illuminate\Support\Str::slug($invoice->status) }}">
                                <span></span>{{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" wire:navigate class="petal-table__action">
                                {{ __('common.button.view') }} <x-ri-arrow-right-line class="size-4" />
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
            <span class="petal-panel__empty-icon petal-panel__empty-icon--purple"><x-ri-receipt-line class="size-5" /></span>
            <div>
                <h3>{{ __('invoices.no_invoices') }}</h3>
                <p>Your invoices will appear here when they are issued.</p>
            </div>
        </div>
        @endforelse
    </section>

    <div class="petal-pagination">{{ $invoices->links() }}</div>
</div>
