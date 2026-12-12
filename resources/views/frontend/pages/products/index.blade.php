@extends('frontend.layouts.app')

@section('content')
    <section class="catalog-section" aria-labelledby="catalog-title">
        <x-site::container>
            <header class="catalog-heading public-page-heading">
                <div>
                    @if ($category)
                        <a href="{{ route('frontend.products.index', app()->getLocale()) }}">{{ __('catalog.products') }}</a>
                    @endif
                    <h1 id="catalog-title">{{ $pageTitle }}</h1>
                    @if ($category)
                        <p class="catalog-copy">{{ $category->localized('description') }}</p>
                    @endif
                </div>
                @if ($category?->image)
                    @include('frontend.pages.products.image', ['image' => $category->image])
                @endif
            </header>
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
                <x-site::button type="submit">{{ __('catalog.filter') }}</x-site::button>
            </form>
            @if ($products->isEmpty())
                <x-site::empty-state>{{ __('catalog.empty') }}</x-site::empty-state>
            @else
                <div class="catalog-grid">
                    @foreach ($products as $product)
                        @include('frontend.components.product-card')
                    @endforeach
                </div>
            @endif
            {{ $products->links('frontend.components.pagination', ['paginationLabel' => __('catalog.products')]) }}
        </x-site::container>
    </section>
@endsection
