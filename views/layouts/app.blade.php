<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if(in_array(app()->getLocale(), config('app.rtl_locales'))) dir="rtl" @endif>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        {{ theme('brand_name', 'Petal Cloud') }}
        @isset($title)
        - {{ $title }}
        @endisset
    </title>
    @livewireStyles
    @vite(['themes/' . config('settings.theme') . '/js/app.js', 'themes/' . config('settings.theme') . '/css/app.css'], config('settings.theme'))
    @include('layouts.colors')

    @if (config('settings.favicon'))
    <link rel="icon" href="{{ Storage::url(config('settings.favicon')) }}">
    @endif
    <meta content="{{ theme('brand_name', 'Petal Cloud') }}@isset($title) - {{ $title }}@endisset" property="og:title">
    <meta content="{{ theme('brand_name', 'Petal Cloud') }}@isset($title) - {{ $title }}@endisset" name="title">
    @isset($description)
    <meta content="{{ $description }}" property="og:description">
    <meta content="{{ $description }}" name="description">
    @endisset
    @isset($image)
    <meta content="{{ $image }}" property="og:image">
    <meta content="{{ $image }}" name="image">
    @endisset

    <meta name="theme-color" content="{{ theme('primary') }}">

    {!! hook('head') !!}
</head>

<body class="w-full bg-background text-base min-h-screen flex flex-col antialiased"
    x-cloak
    x-data="{
        theme: $persist('system').as('theme_mode'),
        systemDark: window.matchMedia('(prefers-color-scheme: dark)').matches,
        init() {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                this.systemDark = e.matches;
            });
        },
        get isDark() {
            return this.theme === 'dark' || (this.theme === 'system' && this.systemDark);
        }
    }"
    :class="{'dark': isDark, 'petal-sidebar-collapsed': $store.layout.sidebarCollapsed}"
>
    {!! hook('body') !!}
    <x-navigation />
    <div class="w-full flex flex-grow">
        @if (isset($sidebar) && $sidebar)
        <x-navigation.sidebar title="$title" />
        @endif
        <div class="flex flex-col flex-grow overflow-auto"
            @if (isset($sidebar) && $sidebar)
            :class="$store.layout.sidebarCollapsed ? 'md:ml-20 rtl:ml-0 rtl:md:mr-20' : 'md:ml-64 rtl:ml-0 rtl:md:mr-64'"
            @endif>
            <main class="mt-16 grow">
                @if (filled(theme('store_announcement', '')))
                <aside class="petal-announcement" x-data="{ visible: true }" x-show="visible" role="status">
                    <p>{{ theme('store_announcement') }}</p>
                    <button type="button" @click="visible = false" aria-label="Dismiss announcement">
                        <x-ri-close-line class="size-4" aria-hidden="true" />
                    </button>
                </aside>
                @endif
                {{ $slot }}
            </main>
            <x-notification />
            <x-confirmation />
            <div class="flex">
                <x-navigation.footer />
            </div>
        </div>
        <x-impersonating />
    </div>
    @livewireScriptConfig
    {!! hook('footer') !!}
</body>

</html>
