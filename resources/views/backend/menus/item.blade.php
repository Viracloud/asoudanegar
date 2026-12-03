@extends('backend.layouts.app')
@section('title', $item->exists ? __('navigation.edit_item') : __('navigation.create_item'))
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">{{ $item->exists ? __('navigation.edit_item') : __('navigation.create_item') }}</h1>
        <a href="{{ route('backend.menus.edit', $menu) }}">{{ __('navigation.items') }}</a>
    </div>
    <form class="card" method="POST" action="{{ $item->exists ? route('backend.menus.items.update', [$menu, $item]) : route('backend.menus.items.store', $menu) }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif
        <div class="card-body">
            @include('backend.components.localized-fields', ['record' => $item, 'fields' => ['label' => 120], 'fieldLabels' => ['label' => __('navigation.item_label')]])
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="parent_id" class="form-label">{{ __('navigation.attributes.parent_id') }}</label>
                    <select id="parent_id" name="parent_id" class="form-select">
                        <option value="">{{ __('navigation.top_level') }}</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" @selected(old('parent_id', $item->parent_id) == $parent->id)>{{ $parent->label(app()->getLocale()) }}</option>
                        @endforeach
                    </select>
                    <p class="form-text">{{ __('navigation.parent_help') }}</p>
                </div>
                <div class="col-12 col-md-6">
                    <label for="sort_order" class="form-label">{{ __('navigation.attributes.sort_order') }}</label>
                    <input class="form-control" name="sort_order" id="sort_order" type="number" min="0" max="65535" required
                        value="{{ is_scalar(old('sort_order', $item->sort_order)) ? old('sort_order', $item->sort_order) : '' }}">
                </div>
                <div class="col-12 col-md-6">
                    <label for="link_type" class="form-label">{{ __('navigation.attributes.link_type') }}</label>
                    <select id="link_type" name="link_type" class="form-select" required>
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected(old('link_type', $item->link_type) === $type)>{{ __('navigation.types.'.$type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label for="destination" class="form-label">{{ __('navigation.attributes.destination') }}</label>
                    <input class="form-control" id="destination" name="destination" dir="ltr" list="known-destinations"
                        aria-describedby="destination-help" maxlength="2048" required
                        value="{{ is_scalar(old('destination', $item->destination)) ? old('destination', $item->destination) : '' }}">
                    <datalist id="known-destinations">
                        @foreach ($destinations as $destination)
                            <option value="{{ $destination }}">{{ __('navigation.destinations')[$destination] }}</option>
                        @endforeach
                    </datalist>
                    <p class="form-text" id="destination-help">{{ __('navigation.destination_help') }}</p>
                </div>
            </div>
            @foreach (['is_active', 'new_window', 'is_cta'] as $field)
                @include('backend.menus.checkbox', ['field' => $field, 'value' => $item->$field])
            @endforeach
        </div>
        <div class="card-footer"><button class="btn btn-primary" type="submit">{{ __('cms.save') }}</button></div>
    </form>
    @if ($item->exists)
        @if ($hasChildren)
            <p class="mt-3">{{ __('navigation.item_has_children') }}</p>
        @else
            @include('backend.menus.delete', ['action' => route('backend.menus.items.destroy', [$menu, $item])])
        @endif
    @endif
@endsection
