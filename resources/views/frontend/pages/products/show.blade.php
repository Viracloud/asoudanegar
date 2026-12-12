@extends('frontend.layouts.app')

@section('content')
    <article class="catalog-section" aria-labelledby="product-title">
        <x-site::container>
            <header class="catalog-heading">
                <div>
                    <a href="{{ route('frontend.products.index', ['locale' => app()->getLocale(), 'category' => $product->category->localized('slug')]) }}">{{ $product->category->localized('name') }}</a>
                    <h1 id="product-title" class="public-page-title">{{ $pageTitle }}</h1>
                    <p class="catalog-copy">{{ $product->localized('summary') }}</p>
                </div>
            </header>
            <div class="catalog-detail">
                <div class="catalog-detail__images">
                    @if ($product->image)
                        @include('frontend.pages.products.image', ['image' => $product->image, 'eager' => true])
                    @endif
                    @if ($product->gallery->isNotEmpty())
                        <h2>{{ __('catalog.gallery') }}</h2>
                        <ul class="catalog-gallery">
                            @foreach ($product->gallery as $image)
                                <li>@include('frontend.pages.products.image')</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div>
                    <h2>{{ __('catalog.description') }}</h2>
                    <p class="catalog-copy">{{ $product->localized('description') }}</p>
                    @include('frontend.pages.products.specifications')
                </div>
            </div>
        </x-site::container>
    </article>
@endsection
