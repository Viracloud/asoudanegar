<article class="catalog-card">
    @if ($product->image)
        @include('frontend.pages.products.image', ['image' => $product->image])
    @endif
    <div class="catalog-card__body">
        <p class="catalog-category">{{ $product->category->localized('name') }}</p>
        <{{ $headingTag ?? 'h2' }}><a href="{{ route('frontend.products.show', ['locale' => app()->getLocale(), 'slug' => $product->localized('slug')]) }}">{{ $product->localized('name') }}</a></{{ $headingTag ?? 'h2' }}>
        <p>{{ $product->localized('summary') }}</p>
    </div>
</article>
