@extends('frontend.layouts.app')

@section('content')
    <section class="catalog-section catalog-listing" aria-labelledby="page-heading">
        <x-site::container>
            <form class="catalog-filters" method="GET" action="{{ route('frontend.products.index', app()->getLocale()) }}">
                <label for="product-search">
                    {{ __('catalog.search') }}
                    <input type="search" id="product-search" name="search" maxlength="160" value="{{ $search }}">
                </label>
                <label for="product-category">
                    {{ __('catalog.category') }}
                    <select id="product-category" name="category">
                        <option value="">{{ __('catalog.all_categories') }}</option>
                        @foreach ($categories as $option)
                            <option value="{{ $option->localized('slug') }}" @selected($category?->id === $option->id)>{{ $option->localized('name') }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="catalog-filters__actions">
                    <x-site::button type="submit">{{ __('catalog.filter') }}</x-site::button>
                    @if ($hasFilters)
                        <x-site::button :href="route('frontend.products.index', app()->getLocale())" variant="secondary">
                            {{ __('catalog.clear_filters') }}
                        </x-site::button>
                    @endif
                </div>
            </form>

            <div class="catalog-results">
                <p class="catalog-results__summary">
                    @if ($category)
                        <strong>{{ $category->localized('name') }}</strong>
                    @endif
                    <span>{{ trans_choice('catalog.result_count', $products->total()) }}</span>
                </p>

                @if ($category && ($category->image || $category->localized('description')))
                    <div class="catalog-results__category">
                        @if ($category->image)
                            @include('frontend.pages.products.image', ['image' => $category->image])
                        @endif
                        @if ($description = $category->localized('description'))
                            <p>{{ $description }}</p>
                        @endif
                    </div>
                @endif
            </div>

            @if ($products->isEmpty())
                <x-site::empty-state>{{ __($products->total() ? 'catalog.empty_page' : 'catalog.empty') }}</x-site::empty-state>
            @else
                <div class="catalog-grid">
                    @foreach ($products as $product)
                        @include('frontend.components.product-card', ['showDetailsButton' => true])
                    @endforeach
                </div>
            @endif
            {{ $products->links('frontend.components.pagination', ['paginationLabel' => __('catalog.products')]) }}
        </x-site::container>
    </section>
@endsection
