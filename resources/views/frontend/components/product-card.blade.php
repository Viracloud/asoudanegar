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
    <div class="catalog-card__body preview-card__body">
        @unless (($homepage ?? false) && $product->image)
            <p class="catalog-category">{{ $product->category->localized('name') }}</p>
        @endunless
        @if ($homepage ?? false)
            <h3 id="catalog-product-{{ $product->id }}">
                <a href="{{ $productUrl }}"><span class="content-preview content-preview--2">{{ $product->localized('name') }}</span></a>
            </h3>
        @else
            <h2 class="content-preview content-preview--2" id="catalog-product-{{ $product->id }}">{{ $product->localized('name') }}</h2>
        @endif
        <x-site::content-preview :summary="$product->localized('summary')" :description="$product->localized('description')" />
        <x-site::button :class="($homepage ?? false) ? 'preview-card__action home-button' : 'preview-card__action'"
            :href="$productUrl" :variant="($homepage ?? false) ? 'primary' : 'secondary'" :aria-describedby="'catalog-product-'.$product->id">
            {{ __('frontend.read_more') }}
        </x-site::button>
    </div>
</article>
