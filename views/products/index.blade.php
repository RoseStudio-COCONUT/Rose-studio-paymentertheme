<div class="container mt-14 petal-catalog"
    x-data="{
        query: '',
        sortBy: 'recommended',
        matches(card) {
            return !this.query.trim() || card.dataset.search.includes(this.query.trim().toLowerCase())
        },
        sortProducts() {
            const cards = [...this.$refs.productCards.querySelectorAll('[data-product-card]')]
            if (this.sortBy === 'name') {
                cards.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name))
            } else if (this.sortBy === 'available') {
                cards.sort((a, b) => Number(b.dataset.available) - Number(a.dataset.available))
            }
            cards.forEach((card, index) => { card.style.order = index })
        },
        visibleCount() {
            return [...this.$refs.productCards.querySelectorAll('[data-product-card]')].filter(card => this.matches(card)).length
        }
    }">
    <div class="flex flex-col md:grid md:grid-cols-4 gap-4">
        <div class="flex flex-col gap-2">
            <div class="petal-catalog__intro">
                <p class="petal-eyebrow">{{ theme('brand_name', 'Petal Cloud') }} catalog</p>
                <h1 class="text-3xl font-bold">{{ $category->name }}</h1>
                @if ($category->description)
                <article class="prose dark:prose-invert">
                    {!! $category->description !!}
                </article>
                @endif
            </div>
            <nav aria-label="Product categories" class="petal-category-nav">
                <h2>Categories</h2>
                @foreach ($categories as $ccategory)
                <a href="{{ route('category.show', ['category' => $ccategory->slug]) }}" wire:navigate
                    @if ($category->id == $ccategory->id) aria-current="page" @endif>
                    <span>{{ $ccategory->name }}</span>
                    @if ($category->id == $ccategory->id)
                    <x-ri-arrow-right-s-line class="size-4" aria-hidden="true" />
                    @endif
                </a>
                @endforeach
            </nav>
        </div>

        <div class="flex flex-col gap-6 col-span-3">
            @if ($childCategories->isNotEmpty())
            <div class="petal-subcategory-grid">
                @foreach ($childCategories as $childCategory)
                <a href="{{ route('category.show', ['category' => $childCategory->slug]) }}" wire:navigate class="petal-subcategory-card">
                    @if ($childCategory->image)
                    <img src="{{ Storage::url($childCategory->image) }}" alt="" loading="lazy">
                    @else
                    <span class="petal-category-card__icon"><x-ri-folder-3-line class="size-5" /></span>
                    @endif
                    <span class="petal-subcategory-card__body">
                        <span class="petal-subcategory-card__title">{{ $childCategory->name }}</span>
                        @if (theme('show_category_description', true) && $childCategory->description)
                        <span class="petal-subcategory-card__description">{{ \Illuminate\Support\Str::limit(strip_tags($childCategory->description), 90) }}</span>
                        @endif
                    </span>
                    <x-ri-arrow-right-line class="size-4 petal-subcategory-card__arrow" aria-hidden="true" />
                </a>
                @endforeach
            </div>
            @endif

            @if ($products->isNotEmpty())
            <div class="petal-catalog__toolbar">
                <div class="petal-catalog__controls">
                    <div role="search" class="petal-search">
                        <x-ri-search-line class="size-5" aria-hidden="true" />
                        <label class="sr-only" for="product-search">Search products in {{ $category->name }}</label>
                        <input id="product-search" x-ref="searchInput" type="search" x-model.debounce.150ms="query"
                            placeholder="Search products..." autocomplete="off">
                        <button type="button" x-show="query" x-cloak @click="query = ''; $refs.searchInput.focus()"
                            aria-label="Clear product search">
                            <x-ri-close-line class="size-4" aria-hidden="true" />
                        </button>
                    </div>
                    <label class="sr-only" for="product-sort">Sort products</label>
                    <select id="product-sort" x-model="sortBy" @change="$nextTick(() => sortProducts())" class="petal-sort">
                        <option value="recommended">Recommended</option>
                        <option value="name">Name: A to Z</option>
                        <option value="available">Available first</option>
                    </select>
                </div>
                <p class="petal-catalog__result-count" aria-live="polite">
                    <span x-text="query ? visibleCount() : {{ $products->count() }}">{{ $products->count() }}</span>
                    <span x-text="query ? (visibleCount() === 1 ? 'product' : 'products') : '{{ $products->count() === 1 ? 'product' : 'products' }}'">
                        {{ $products->count() === 1 ? 'product' : 'products' }}
                    </span>
                </p>
            </div>
            @endif

            <div x-ref="productCards" class="petal-product-grid">
                @foreach ($products as $product)
                <article data-product-card
                    data-name="{{ \Illuminate\Support\Str::lower($product->name) }}"
                    data-available="{{ $product->stock !== 0 && $product->price()->available ? '1' : '0' }}"
                    data-search="{{ \Illuminate\Support\Str::lower($product->name . ' ' . strip_tags($product->description ?? '')) }}"
                    x-show="matches($el)" class="petal-product-card">
                    <a href="{{ route('products.show', ['category' => $category, 'product' => $product->slug]) }}"
                        wire:navigate class="petal-product-card__media"
                        aria-label="View product details: {{ $product->name }}">
                        @if ($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                        <span class="petal-product-card__placeholder"><x-ri-server-line class="size-7" /></span>
                        @endif
                        @if ($product->stock === 0)
                        <span class="petal-stock-indicator petal-stock-indicator--unavailable">
                            <span></span>{{ __('product.out_of_stock', ['product' => $product->name]) }}
                        </span>
                        @elseif($product->stock > 0)
                        <span class="petal-stock-indicator"><span></span>{{ __('product.in_stock') }}</span>
                        @endif
                    </a>
                    <div class="petal-product-card__body">
                        <div>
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
                                @if ($product->stock !== 0 && $product->price()->available && theme('direct_checkout', false))
                                <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}"
                                    wire:navigate>
                                    <x-button.primary class="!w-auto">{{ __('product.add_to_cart') }}</x-button.primary>
                                </a>
                                @else
                                <a href="{{ route('products.show', ['category' => $category, 'product' => $product->slug]) }}"
                                    wire:navigate>
                                    <x-button.primary class="!w-auto">{{ __('common.button.view') }}</x-button.primary>
                                </a>
                                @if ($product->stock !== 0 && $product->price()->available)
                                <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}"
                                    wire:navigate>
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

            <div x-show="query.trim() && visibleCount() === 0" x-cloak class="petal-search-empty" role="status">
                <x-ri-search-line class="size-6" aria-hidden="true" />
                <h3>No matching products</h3>
                <p>Try a different search term or clear your search.</p>
                <button type="button" @click="query = ''" class="petal-search-empty__clear">Clear search</button>
            </div>
        </div>
    </div>
</div>
