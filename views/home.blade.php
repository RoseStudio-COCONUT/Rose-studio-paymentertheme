@php
    $primaryCategory = $categories->first();
    $featuredProducts = $categories
        ->flatMap(function ($category) {
            return $category->products->map(function ($product) use ($category) {
                return ['category' => $category, 'product' => $product];
            });
        })
        ->unique(fn ($item) => $item['product']->id)
        ->filter(fn ($item) => !$item['product']->hidden && $item['product']->stock !== 0 && $item['product']->price()->available)
        ->take(3);
@endphp

<div class="petal-home">
    <section class="petal-hero">
        <div class="container petal-hero__grid @if (!theme('show_home_hero_visual', true)) petal-hero__grid--single @endif">
            <div class="petal-hero__content">
                <p class="petal-eyebrow">
                    <span class="petal-eyebrow__dot" aria-hidden="true"></span>
                    {{ theme('home_hero_eyebrow', 'Hosting, made simple') }}
                </p>
                <h1>{{ theme('home_hero_title', 'More time for what you') }} <span>{{ theme('home_hero_highlight', 'build.') }}</span></h1>
                <div class="petal-hero__description">
                    <article class="prose dark:prose-invert">
                        {!! Str::markdown(theme('home_page_text', 'Hosting, made simple.'), [
                            'allow_unsafe_links' => false,
                            'renderer' => ['soft_break' => '<br>'],
                        ]) !!}
                    </article>
                </div>
                <div class="petal-hero__actions">
                    <a href="{{ $primaryCategory ? route('category.show', ['category' => $primaryCategory->slug]) : '#hosting-categories' }}" @if($primaryCategory) wire:navigate @endif>
                        <x-button.primary class="!w-auto">
                            {{ theme('home_hero_cta', 'Explore hosting') }}
                            <x-ri-arrow-right-line class="size-4" />
                        </x-button.primary>
                    </a>
                    @auth
                    <a href="{{ route('dashboard') }}" wire:navigate class="petal-hero__secondary">
                        {{ theme('home_hero_secondary_cta', 'Go to client area') }}
                        <x-ri-arrow-right-line class="size-4" />
                    </a>
                    @else
                    <a href="{{ route('login') }}" wire:navigate class="petal-hero__secondary">
                        {{ theme('home_hero_guest_cta', 'Sign in') }}
                    </a>
                    @endauth
                </div>
                <div class="petal-hero__proof">
                    <span><x-ri-checkbox-circle-line class="size-4" /> {{ theme('home_hero_proof_one', 'Clear product options') }}</span>
                    <span><x-ri-checkbox-circle-line class="size-4" /> {{ theme('home_hero_proof_two', 'Billing in one place') }}</span>
                </div>
            </div>

            @if (theme('show_home_hero_visual', true))
            <div class="petal-hero__visual" aria-hidden="true">
                <div class="petal-orbit petal-orbit--outer"></div>
                <div class="petal-orbit petal-orbit--inner"></div>
                <div class="petal-cloud-card">
                    <div class="petal-cloud-card__top">
                        <span class="petal-cloud-mark"><x-logo class="size-7 text-primary" /></span>
                        <span class="petal-cloud-card__label">{{ Str::upper(theme('brand_name', 'Petal Cloud')) }}</span>
                        <span class="petal-cloud-card__dots">•••</span>
                    </div>
                    <div class="petal-cloud-card__body">
                        <span class="petal-cloud-card__caption">{{ theme('home_hero_card_caption', 'Your next project') }}</span>
                        <span class="petal-cloud-card__title">{{ theme('home_hero_card_title', 'Starts here.') }}</span>
                        <div class="petal-cloud-card__rule"></div>
                        <div class="petal-cloud-card__row">
                            <span class="petal-cloud-card__icon"><x-ri-server-line class="size-4" /></span>
                            <span>{{ theme('home_hero_card_step_one', 'Choose a hosting plan') }}</span>
                            <x-ri-arrow-right-line class="size-4 ml-auto text-muted" />
                        </div>
                        <div class="petal-cloud-card__row">
                            <span class="petal-cloud-card__icon petal-cloud-card__icon--purple"><x-ri-settings-3-line class="size-4" /></span>
                            <span>{{ theme('home_hero_card_step_two', 'Configure what you need') }}</span>
                            <x-ri-arrow-right-line class="size-4 ml-auto text-muted" />
                        </div>
                        <div class="petal-cloud-card__row">
                            <span class="petal-cloud-card__icon petal-cloud-card__icon--green"><x-ri-shield-check-line class="size-4" /></span>
                            <span>{{ theme('home_hero_card_step_three', 'Manage it from your account') }}</span>
                            <x-ri-arrow-right-line class="size-4 ml-auto text-muted" />
                        </div>
                    </div>
                </div>
                <div class="petal-float-card petal-float-card--top">
                    <x-ri-flashlight-line class="size-4 text-primary" />
                    <span>{{ theme('home_hero_float_one', 'Made for your next idea') }}</span>
                </div>
                @if (!config('settings.tickets_disabled', false))
                <div class="petal-float-card petal-float-card--bottom">
                    <x-ri-customer-service-2-line class="size-4 text-secondary" />
                    <span>{{ theme('home_hero_float_two', 'Support when you need it') }}</span>
                </div>
                @endif
            </div>
            @endif
        </div>
        <div class="petal-hero__fade"></div>
    </section>

    <section id="hosting-categories" class="container petal-section">
        <div class="petal-section__heading">
            <div>
                <p class="petal-eyebrow">{{ theme('home_categories_eyebrow', 'Find your fit') }}</p>
                <h2>{{ theme('home_categories_title', 'Hosting for what’s next.') }}</h2>
                <p>{{ theme('home_categories_description', 'Explore the services currently available from ' . theme('brand_name', 'Petal Cloud') . '.') }}</p>
            </div>
            @if ($categories->isNotEmpty())
            <a href="{{ route('category.show', ['category' => $primaryCategory->slug]) }}" wire:navigate class="petal-text-link">
            {{ theme('home_categories_link', 'Browse hosting') }} <x-ri-arrow-right-line class="size-4" />
            </a>
            @endif
        </div>

        @if ($categories->isNotEmpty())
        <div class="petal-category-grid">
            @foreach ($categories as $category)
            <a href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate class="petal-category-card">
                @if ($category->image)
                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="petal-category-card__image">
                @else
                <span class="petal-category-card__icon"><x-ri-cloud-line class="size-6" /></span>
                @endif
                <span class="petal-category-card__body">
                    <span class="petal-category-card__title">{{ $category->name }}</span>
                    @if(theme('show_category_description', true) && $category->description)
                    <span class="petal-category-card__description">{{ \Illuminate\Support\Str::limit(strip_tags($category->description), 150) }}</span>
                    @else
                    <span class="petal-category-card__description">View available products and options.</span>
                    @endif
                </span>
                <span class="petal-category-card__arrow"><x-ri-arrow-right-line class="size-4" /></span>
            </a>
            @endforeach
        </div>
        @else
        <div class="petal-empty-catalog">
            <x-ri-inbox-2-line class="size-6" />
            <p>Hosting products will appear here when they’re added to the catalog.</p>
        </div>
        @endif
    </section>

    @if ($featuredProducts->isNotEmpty() && theme('show_home_featured_products', true))
    <section class="container petal-section petal-featured">
        <div class="petal-section__heading">
            <div>
                <p class="petal-eyebrow">{{ theme('home_featured_eyebrow', 'Explore the catalog') }}</p>
                <h2>{{ theme('home_featured_title', 'Available hosting.') }}</h2>
                <p>{{ theme('home_featured_description', 'Products and prices are shown directly from the current catalog.') }}</p>
            </div>
        </div>
        <div class="petal-featured-grid">
            @foreach ($featuredProducts as $item)
            @php($product = $item['product'])
            @php($category = $item['category'])
            <article class="petal-featured-card">
                <a href="{{ route('products.show', ['category' => $category->slug, 'product' => $product->slug]) }}" wire:navigate class="petal-featured-card__media">
                    @if ($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                    @else
                    <span class="petal-featured-card__placeholder"><x-ri-server-line class="size-8" /></span>
                    @endif
                    <span class="petal-featured-card__category">{{ $category->name }}</span>
                </a>
                <div class="petal-featured-card__body">
                    <div class="petal-featured-card__heading">
                        <h3>{{ $product->name }}</h3>
                        <span class="petal-stock-indicator"><span></span> Available</span>
                    </div>
                    @if ($product->description)
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($product->description), 110) }}</p>
                    @else
                    <p>See product details and available configuration options.</p>
                    @endif
                    <div class="petal-featured-card__footer">
                        <span class="petal-featured-card__price">{{ $product->price()->formatted->price }}</span>
                        <a href="{{ route('products.show', ['category' => $category->slug, 'product' => $product->slug]) }}" wire:navigate class="petal-featured-card__link">
                            View details <x-ri-arrow-right-line class="size-4" />
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    @if (theme('show_home_benefits', true))
    <section class="petal-benefits">
        <div class="container petal-section">
            <div class="petal-section__heading">
                <div>
                    <p class="petal-eyebrow">{{ theme('home_benefits_eyebrow', 'A better way to manage hosting') }}</p>
                    <h2>{{ theme('home_benefits_title', 'The essentials, all in one place.') }}</h2>
                </div>
            </div>
            <div class="petal-benefit-grid">
                <article class="petal-benefit-card">
                    <span class="petal-benefit-card__icon"><x-ri-layout-grid-line class="size-5" /></span>
                    <h3>{{ theme('home_benefit_one_title', 'Choose with clarity') }}</h3>
                    <p>{{ theme('home_benefit_one_text', 'Compare available products, billing options, and configurations before you order.') }}</p>
                </article>
                <article class="petal-benefit-card">
                    <span class="petal-benefit-card__icon petal-benefit-card__icon--purple"><x-ri-bill-line class="size-5" /></span>
                    <h3>{{ theme('home_benefit_two_title', 'Billing made simple') }}</h3>
                    <p>{{ theme('home_benefit_two_text', 'Keep invoices, payment status, and service details together in your client area.') }}</p>
                </article>
                @if (!config('settings.tickets_disabled', false))
                <article class="petal-benefit-card">
                    <span class="petal-benefit-card__icon petal-benefit-card__icon--green"><x-ri-customer-service-2-line class="size-5" /></span>
                    <h3>{{ theme('home_benefit_three_title', 'Help close at hand') }}</h3>
                    <p>{{ theme('home_benefit_three_text', 'Open a support ticket and follow the conversation from your account.') }}</p>
                </article>
                @endif
            </div>
        </div>
    </section>
    @endif
    @if (filled(theme('home_page_faq', '')))
    <section class="container petal-section petal-faq">
        <div class="petal-section__heading">
            <div>
                <p class="petal-eyebrow">{{ theme('home_faq_eyebrow', 'Good to know') }}</p>
                <h2>{{ theme('home_faq_title', 'Frequently asked questions.') }}</h2>
            </div>
        </div>
        <article class="petal-faq__content prose dark:prose-invert">
            {!! Str::markdown(theme('home_page_faq'), ['allow_unsafe_links' => false]) !!}
        </article>
    </section>
    @endif
    {!! hook('pages.home') !!}
</div>
