@php
$lightLogo = config('settings.logo');
$darkLogo = config('settings.logo_dark');
$brandName = theme('brand_name', 'Petal Cloud');
@endphp

@if ($lightLogo && $darkLogo)
<img src="{{ Storage::url($lightLogo) }}" alt="{{ $brandName }}" {{ $attributes->merge(['class' => 'w-auto inline-block dark:hidden']) }}>
<img src="{{ Storage::url($darkLogo) }}" alt="{{ $brandName }}" {{ $attributes->merge(['class' => 'w-auto hidden dark:inline-block']) }}>
@elseif ($lightLogo)
<img src="{{ Storage::url($lightLogo) }}" alt="{{ $brandName }}" {{ $attributes->merge(['class' => 'w-auto inline-block']) }}>
@elseif ($darkLogo)
<img src="{{ Storage::url($darkLogo) }}" alt="{{ $brandName }}" {{ $attributes->merge(['class' => 'w-auto inline-block']) }}>
@else
<svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="{{ $brandName }}" role="img" data-brand-mark {{ $attributes->merge(['class' => 'w-auto inline-block']) }}>
    <path d="M20 5.25c4.25 0 6.72 4.93 4.59 8.6L20 21.75l-4.59-7.9C13.28 10.18 15.75 5.25 20 5.25Z" fill="currentColor" />
    <path d="M34.75 20c0 4.25-4.93 6.72-8.6 4.59L18.25 20l7.9-4.59c3.67-2.13 8.6.34 8.6 4.59Z" fill="currentColor" opacity=".8" />
    <path d="M20 34.75c-4.25 0-6.72-4.93-4.59-8.6L20 18.25l4.59 7.9c2.13 3.67-.34 8.6-4.59 8.6Z" fill="currentColor" opacity=".65" />
    <path d="M5.25 20c0-4.25 4.93-6.72 8.6-4.59l7.9 4.59-7.9 4.59c-3.67 2.13-8.6-.34-8.6-4.59Z" fill="currentColor" opacity=".9" />
    <circle cx="20" cy="20" r="3.1" fill="currentColor" />
</svg>
@endif
