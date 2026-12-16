<div class="container mt-14">
    <div class="petal-product-detail @if (!$product->image) petal-product-detail--solo @endif">
        @if ($product->image)
        <div class="petal-product-detail__media">
            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
        </div>
        @endif
        <div class="petal-product-detail__content">
            <a href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate class="petal-back-link">
                <x-ri-arrow-left-line class="size-4" />
                {{ $category->name }}
            </a>
            @if ($product->stock === 0)
            <span class="petal-stock-indicator petal-stock-indicator--unavailable">
                <span></span>{{ __('product.out_of_stock', ['product' => $product->name]) }}
            </span>
            @elseif($product->stock > 0)
            <span class="petal-stock-indicator"><span></span>{{ __('product.in_stock') }}</span>
            @endif
            <h1>{{ $product->name }}</h1>
            <p class="petal-product-detail__price">{{ $product->price()->formatted->price }}</p>
            <article class="prose dark:prose-invert">
                {!! $product->description !!}
            </article>
            @if ($product->stock !== 0 && $product->price()->available)
            <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}"
                wire:navigate class="petal-product-detail__action">
                <x-button.primary class="!w-auto">
                    {{ __('product.add_to_cart') }}
                    <x-ri-arrow-right-line class="size-4" />
                </x-button.primary>
            </a>
            @endif
        </div>
    </div>
</div>
