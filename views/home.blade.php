@php
    $shopProducts = $categories
        ->flatMap(function ($category) {
            return $category->products->map(function ($product) use ($category) {
                return ['category' => $category, 'product' => $product];
            });
        })
        ->unique(fn ($item) => $item['product']->id)
        ->filter(fn ($item) => !$item['product']->hidden)
        ->values();
@endphp

<div class="container mt-14 petal-shop"
    x-data="{
        query: '',
        category: '',
        sortBy: 'recommended',
        cards() {
            return [...this.$refs.productCards.querySelectorAll('[data-product-card]')]
        },
        matches(card) {
            const matchesQuery = !this.query.trim() || card.dataset.search.includes(this.query.trim().toLowerCase())
            const matchesCategory = !this.category || card.dataset.category === this.category
            return matchesQuery && matchesCategory
        },
        sortProducts() {
            const cards = this.cards()
            if (this.sortBy === 'name') {
                cards.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name))
            } else if (this.sortBy === 'available') {
                cards.sort((a, b) => Number(b.dataset.available) - Number(a.dataset.available))
            }
            cards.forEach((card, index) => { card.style.order = index })
        },
        visibleCount() {
            return this.cards().filter(card => this.matches(card)).length
        }
    }">
    <header class="petal-shop__header">
        <div>
            <p class="petal-eyebrow">
                <span class="petal-shop__eyebrow-mark" aria-hidden="true"></span>
                {{ theme('brand_name', 'Petal Cloud') }} / Catalog
            </p>
            <h1>{{ theme('shop_title', 'Choose your hosting.') }}</h1>
            <p>{{ theme('shop_description', 'Browse available products and find the right plan for your project.') }}</p>
            <div class="petal-shop__signals" aria-label="Catalog summary">
                <span><x-ri-box-3-line class="size-4" aria-hidden="true" /> {{ $shopProducts->count() }} {{ \Illuminate\Support\Str::plural('product', $shopProducts->count()) }}</span>
                <span><x-ri-folders-line class="size-4" aria-hidden="true" /> {{ $categories->count() }} {{ \Illuminate\Support\Str::plural('category', $categories->count()) }}</span>
            </div>
        </div>
        @auth
        <a href="{{ route('dashboard') }}" wire:navigate class="petal-dashboard__browse">
            <x-ri-user-line class="size-4" />
            {{ __('navigation.dashboard') }}
        </a>
        @else
        <a href="{{ route('login') }}" wire:navigate class="petal-dashboard__browse">
            <x-ri-login-box-line class="size-4" />
            {{ __('navigation.login') }}
        </a>
        @endauth
    </header>

    @if ($categories->isNotEmpty())
    <nav class="petal-shop__categories" aria-label="Shop categories">
        <button type="button" @click="category = ''" :aria-pressed="category === ''"
            :class="category === '' ? 'is-active' : ''">All products</button>
        @foreach ($categories as $category)
        <button type="button" @click="category = '{{ $category->id }}'"
            :aria-pressed="category === '{{ $category->id }}'"
            :class="category === '{{ $category->id }}' ? 'is-active' : ''">
            {{ $category->name }}
        </button>
        @endforeach
    </nav>
    @endif

    @if ($shopProducts->isNotEmpty())
    <div class="petal-catalog__toolbar petal-shop__toolbar">
        <div class="petal-catalog__controls">
            <div role="search" class="petal-search">
                <x-ri-search-line class="size-5" aria-hidden="true" />
                <label class="sr-only" for="shop-search">{{ theme('shop_search_placeholder', 'Search products...') }}</label>
                <input id="shop-search" x-ref="searchInput" type="search" x-model.debounce.150ms="query"
                    placeholder="{{ theme('shop_search_placeholder', 'Search products...') }}" autocomplete="off">
                <button type="button" x-show="query" x-cloak @click="query = ''; $refs.searchInput.focus()"
                    aria-label="Clear product search">
                    <x-ri-close-line class="size-4" aria-hidden="true" />
                </button>
            </div>
            <label class="sr-only" for="shop-category">Filter by category</label>
            <select id="shop-category" x-model="category" class="petal-sort">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="shop-sort">Sort products</label>
            <select id="shop-sort" x-model="sortBy" @change="$nextTick(() => sortProducts())" class="petal-sort">
                <option value="recommended">Recommended</option>
                <option value="name">Name: A to Z</option>
                <option value="available">Available first</option>
            </select>
        </div>
        <p class="petal-catalog__result-count" aria-live="polite">
            <span x-text="query || category ? visibleCount() : {{ $shopProducts->count() }}">{{ $shopProducts->count() }}</span>
            <span x-text="query || category ? (visibleCount() === 1 ? 'product' : 'products') : '{{ $shopProducts->count() === 1 ? 'product' : 'products' }}'">
                {{ $shopProducts->count() === 1 ? 'product' : 'products' }}
            </span>
        </p>
    </div>

    <div x-ref="productCards" class="petal-product-grid petal-shop__products">
        @foreach ($shopProducts as $item)
        @php
            $product = $item['product'];
            $category = $item['category'];
            $available = $product->stock !== 0 && $product->price()->available;
            $outOfStock = $product->stock === 0;
        @endphp
        <article data-product-card
            data-name="{{ \Illuminate\Support\Str::lower($product->name) }}"
            data-category="{{ $category->id }}"
            data-available="{{ $available ? '1' : '0' }}"
            data-search="{{ \Illuminate\Support\Str::lower($product->name . ' ' . strip_tags($product->description ?? '') . ' ' . $category->name) }}"
            x-show="matches($el)" class="petal-product-card">
            <a href="{{ route('products.show', ['category' => $category, 'product' => $product->slug]) }}"
                wire:navigate class="petal-product-card__media"
                aria-label="View product details: {{ $product->name }}">
                @if ($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                @else
                <span class="petal-product-card__placeholder"><x-ri-server-line class="size-7" /></span>
                @endif
                <span class="petal-stock-indicator {{ $outOfStock ? 'petal-stock-indicator--unavailable' : '' }}">
                    <span></span>{{ $outOfStock ? __('product.out_of_stock', ['product' => $product->name]) : __('product.in_stock') }}
                </span>
            </a>
            <div class="petal-product-card__body">
                <div>
                    <p class="petal-shop__category">{{ $category->name }}</p>
                    <h2>{{ $product->name }}</h2>
                    @if ($product->description)
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($product->description), 105) }}</p>
                    @else
                    <p>View product details and available configuration options.</p>
                    @endif
                </div>
                <div class="petal-product-card__footer">
                    <span class="petal-product-card__price">{{ $product->price()->formatted->price }}</span>
                    <div class="petal-product-card__actions">
                        @if ($available && theme('direct_checkout', false))
                        <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}" wire:navigate>
                            <x-button.primary class="!w-auto">{{ __('product.add_to_cart') }}</x-button.primary>
                        </a>
                        @else
                        <a href="{{ route('products.show', ['category' => $category, 'product' => $product->slug]) }}" wire:navigate>
                            <x-button.primary class="!w-auto">{{ __('common.button.view') }}</x-button.primary>
                        </a>
                        @if ($available)
                        <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}" wire:navigate>
                            <x-button.secondary aria-label="{{ __('product.add_to_cart') }}">
                                <x-ri-shopping-bag-4-fill class="size-5" />
                            </x-button.secondary>
                        </a>
                        @endif
                        @endif
                    </div>
                </div>
            </div>
        </article>
        @endforeach
    </div>

    <div x-show="(query.trim() || category) && visibleCount() === 0" x-cloak class="petal-search-empty" role="status">
        <x-ri-search-line class="size-6" aria-hidden="true" />
        <h3>No matching products</h3>
        <p>Try another search or choose a different category.</p>
        <button type="button" @click="query = ''; category = ''" class="petal-search-empty__clear">Clear filters</button>
    </div>
    @else
    <div class="petal-empty-catalog petal-shop__empty">
        <x-ri-inbox-2-line class="size-6" />
        <p>No products are available right now. Please check back soon.</p>
    </div>
    @endif
</div>
