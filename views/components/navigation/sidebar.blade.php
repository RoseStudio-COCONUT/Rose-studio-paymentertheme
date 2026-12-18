<aside id="main-aside" class="petal-sidebar mt-14 w-64 h-screen md:flex hidden flex-col border-e border-neutral bg-background-secondary fixed top-0 left-0 rtl:right-0 z-10">
    <div class="petal-sidebar__brand">
        <a href="{{ route('home') }}" wire:navigate class="petal-sidebar__brand-link">
            <x-logo class="size-8" />
            <span x-show="!$store.layout.sidebarCollapsed" x-cloak>{{ theme('brand_name', 'Petal Cloud') }}</span>
        </a>
        <button type="button" @click="$store.layout.sidebarCollapsed = !$store.layout.sidebarCollapsed"
            :aria-label="$store.layout.sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            :title="$store.layout.sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            class="petal-sidebar__toggle">
            <x-ri-arrow-left-s-line class="size-4" />
        </button>
    </div>
    <x-navigation.sidebar-links />
</aside>
