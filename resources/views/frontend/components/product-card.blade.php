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
        <{{ $headingTag ?? 'h2' }}><a href="{{ route('frontend.products.show', ['locale' => app()->getLocale(), 'slug' => $product->localized('slug')]) }}">{{ $product->localized('name') }}</a></{{ $headingTag ?? 'h2' }}>
        <p>{{ $product->localized('summary') }}</p>
    </div>
</article>
