<section id="products" class="catalog-section home-products" aria-labelledby="home-products-title">
    <x-site::container>
        <header class="home-products__heading">
            <h2 class="home-section-title" id="home-products-title">{{ __('catalog.products') }}</h2>
            <x-site::button class="home-button" :href="route('frontend.products.index', app()->getLocale())" variant="secondary">{{ __('catalog.browse') }}</x-site::button>
        </header>
        <div class="catalog-grid">
            @foreach ($products as $product)
                @include('frontend.components.product-card', ['homepage' => true])
            @endforeach
        </div>
    </x-site::container>
</section>
