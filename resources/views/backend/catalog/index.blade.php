@extends('backend.layouts.app')
@section('title', __('catalog.'.$resource))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('catalog.'.$resource) }}</h1>
        <a class="btn-admin-primary" href="{{ route('backend.'.$resource.'.create') }}">{{ __('catalog.create') }}</a>
    </div>
    @if ($productMode)
        <form method="GET" class="card-custom-p d-flex flex-wrap gap-2 align-items-end mb-3">
            <div>
                <label for="catalog-search" class="label-custom">{{ __('catalog.search') }}</label>
                <input class="form-control-custom" id="catalog-search" name="search" type="search" maxlength="160" value="{{ $search }}">
            </div>
            <div>
                <label for="catalog-category" class="label-custom">{{ __('catalog.category') }}</label>
                <select class="form-control-custom" id="catalog-category" name="category">
                    <option value="">{{ __('catalog.all_categories') }}</option>
                    @foreach ($categories as $option)
                        <option value="{{ $option->id }}" @selected($category === $option->id)>{{ $option->localized('name') }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-outline-primary">{{ __('catalog.filter') }}</button>
        </form>
    @endif
    <div class="table-responsive mb-3">
        <table class="table align-middle">
            <thead><tr>
                <th scope="col">{{ __('catalog.name') }}</th>
                <th scope="col">{{ __('catalog.is_published') }}</th>
                <th scope="col">{{ $productMode ? __('catalog.category') : __('catalog.products') }}</th>
                <th scope="col">{{ __('services.display_order') }}</th>
                <th scope="col">{{ __('services.actions') }}</th>
            </tr></thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        <th scope="row"><bdi>{{ $record->localized('name') ?? __('catalog.untitled') }}</bdi> <small>#{{ $record->id }}</small></th>
                        <td>{{ $record->is_published ? __('hero.published') : __('hero.draft') }}</td>
                        <td>{{ $productMode ? ($record->category?->localized('name') ?? __('catalog.no_category')) : $record->products_count }}</td>
                        <td>{{ $record->display_order }}</td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('backend.'.$resource.'.edit', $record) }}">{{ __('services.edit') }}</a>
                            @if ($productMode)
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('backend.products.show', $record) }}">{{ __('about.preview') }}</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">{{ __($productMode ? 'catalog.empty' : 'catalog.empty_categories') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $records->links('pagination::bootstrap-5') }}
@endsection
