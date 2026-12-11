@extends('backend.layouts.app')
@section('title', __('about.preview'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h1 class="h3 mb-0">{{ $category->localized('name') ?? __('catalog.untitled') }}</h1>
        @include('backend.components.row-actions', [
            'label' => $category->localized('name') ?? __('catalog.untitled'),
            'viewUrl' => null,
            'editUrl' => route('backend.product-categories.edit', $category),
            'deleteUrl' => route('backend.product-categories.edit', $category).'#delete-record',
        ])
    </div>
    <article class="card mb-4">
        <div class="card-body">
            <p>{{ __('catalog.is_published') }}: {{ $category->is_published ? __('hero.published') : __('hero.draft') }}</p>
            <p>{{ __('services.display_order') }}: {{ $category->display_order }}</p>
            @if ($category->image)
                <img class="img-fluid mb-3" src="{{ route('backend.media.preview', $category->image) }}" alt="{{ $category->image->alt() ?? '' }}">
            @endif
            @foreach (config('locales.supported') as $code => $language)
                <section class="card-custom-p mb-3" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
                    <h2 class="h5">{{ $category->localized('name', $code) ?? $language['label'] }}</h2>
                    <p>{{ $category->localized('description', $code) }}</p>
                    <small dir="ltr"><bdi>{{ $category->localized('slug', $code) }}</bdi></small>
                </section>
            @endforeach
            <p>{{ __('catalog.products') }}: {{ $category->products()->count() }}</p>
        </div>
    </article>
@endsection
