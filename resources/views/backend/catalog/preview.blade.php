@extends('backend.layouts.app')
@section('title', __('about.preview'))

@section('content')
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-outline-primary" href="{{ route('backend.products.edit', $product) }}">{{ __('services.edit') }}</a>
        <a class="btn btn-outline-primary" href="{{ route('backend.products.index') }}">{{ __('catalog.back') }}</a>
    </div>
    <article class="card">
        <div class="card-body">
            <h1 class="h3">{{ $product->localized('name') ?? __('catalog.untitled') }}</h1>
            <p>{{ $product->localized('summary') }}</p>
            <p class="text-break">{{ $product->localized('description') }}</p>
            @include('frontend.pages.products.specifications')
            <div class="d-flex flex-wrap gap-3">
                @foreach (collect([$product->image])->filter()->concat($product->gallery) as $image)
                    <img class="img-fluid" width="220" src="{{ route('backend.media.preview', $image) }}" alt="{{ $image->alt() ?? '' }}">
                @endforeach
            </div>
        </div>
    </article>
@endsection
