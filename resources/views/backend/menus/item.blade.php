@extends('backend.layouts.app')
@section('title', $item->exists ? __('navigation.edit_item') : __('navigation.create_item'))
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">{{ $item->exists ? __('navigation.edit_item') : __('navigation.create_item') }}</h1>
        <a href="{{ route('backend.menus.edit', $menu) }}">{{ __('navigation.items') }}</a>
    </div>
    <form class="card admin-form" method="POST" action="{{ $item->exists ? route('backend.menus.items.update', [$menu, $item]) : route('backend.menus.items.store', $menu) }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif
        @include('backend.components.form-heading', ['title' => $item->exists ? __('navigation.edit_item') : __('navigation.create_item')])
        <div class="card-body">
            @include('backend.components.localized-fields', ['record' => $item, 'fields' => ['label' => 120], 'fieldLabels' => ['label' => __('navigation.item_label')]])
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="parent_id" class="label-custom">{{ __('navigation.attributes.parent_id') }}</label>
                    <select id="parent_id" name="parent_id" class="form-control-custom">
                        <option value="">{{ __('navigation.top_level') }}</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" @selected(old('parent_id', $item->parent_id) == $parent->id)>{{ $parent->label(app()->getLocale()) }}</option>
                        @endforeach
                    </select>
                    <p class="form-text">{{ __('navigation.parent_help') }}</p>
                </div>
                <div class="col-12 col-md-6">
                    <label for="sort_order" class="label-custom">{{ __('navigation.attributes.sort_order') }}</label>
                    <input class="form-control-custom" name="sort_order" id="sort_order" type="number" min="0" max="65535" step="1" required
                        value="{{ is_scalar(old('sort_order', $item->sort_order)) ? old('sort_order', $item->sort_order) : '' }}">
                </div>
                <div class="col-12 col-md-6">
                    <label for="link_type" class="label-custom">{{ __('navigation.attributes.link_type') }}</label>
                    <select id="link_type" name="link_type" class="form-control-custom" required>
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected(old('link_type', $item->link_type) === $type)>{{ __('navigation.types.'.$type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label for="destination" class="label-custom">{{ __('navigation.attributes.destination') }}</label>
                    <input class="form-control-custom" id="destination" name="destination" dir="ltr" list="known-destinations"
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
            </section>
            @foreach (['is_active', 'new_window', 'is_cta'] as $field)
                @include('backend.menus.checkbox', ['field' => $field, 'value' => $item->$field])
            @endforeach
        </div>
        <div class="card-footer"><button class="btn-admin-primary" type="submit">{{ __('cms.save') }}</button></div>
    </form>
    @if ($item->exists)
        @if ($hasChildren)
            <p class="mt-3">{{ __('navigation.item_has_children') }}</p>
        @else
            @include('backend.menus.delete', ['action' => route('backend.menus.items.destroy', [$menu, $item])])
        @endif
    @endif
@endsection

@include('backend.components.cms-assets')
