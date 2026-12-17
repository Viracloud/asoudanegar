@php($productUrl = route('frontend.products.show', ['locale' => app()->getLocale(), 'slug' => $product->localized('slug')]))

<article class="catalog-card">
    @if (($homepage ?? false) && $product->image)
        <div class="catalog-card__media">
            @include('frontend.pages.products.image', ['image' => $product->image])
            <p class="catalog-category">{{ $product->category->localized('name') }}</p>
        </div>
    @elseif ($product->image)
        @include('frontend.pages.products.image', ['image' => $product->image])
    @endif
    <div class="catalog-card__body">
        @unless (($homepage ?? false) && $product->image)
            <p class="catalog-category">{{ $product->category->localized('name') }}</p>
        @endunless
        @if ($showDetailsButton ?? false)
            <h2 id="catalog-product-{{ $product->id }}">{{ $product->localized('name') }}</h2>
        @else
            <{{ $headingTag ?? 'h2' }}><a href="{{ $productUrl }}">{{ $product->localized('name') }}</a></{{ $headingTag ?? 'h2' }}>
        @endif
        <p>{{ $product->localized('summary') }}</p>
        @if ($showDetailsButton ?? false)
            <x-site::button :href="$productUrl" variant="secondary" :aria-describedby="'catalog-product-'.$product->id">
                {{ __('catalog.details') }}
            </x-site::button>
        @endif
    </div>
</article>
