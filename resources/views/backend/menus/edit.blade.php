@extends('backend.layouts.app')
@section('title', $menu->exists ? __('navigation.edit_menu') : __('navigation.create_menu'))
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">{{ $menu->exists ? __('navigation.edit_menu') : __('navigation.create_menu') }}</h1>
        <a href="{{ route('backend.menus.index') }}">{{ __('navigation.menus') }}</a>
    </div>
    <form class="card admin-form mb-4" method="POST" action="{{ $menu->exists ? route('backend.menus.update', $menu) : route('backend.menus.store') }}">
        @csrf
        @if ($menu->exists) @method('PUT') @endif
        @include('backend.components.form-heading', ['title' => $menu->exists ? __('navigation.edit_menu') : __('navigation.create_menu')])
        <div class="card-body">
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                <div class="row g-3">
                @include('backend.components.cms-field', ['field' => 'identifier', 'label' => __('navigation.attributes.identifier'), 'value' => $menu->identifier, 'limit' => 64, 'dir' => 'ltr'])
                <div class="col-12 col-md-6">
                    <label for="location" class="label-custom">{{ __('navigation.attributes.location') }}</label>
                    <select id="location" name="location" class="form-control-custom" required>
                        @foreach (\App\Models\Menu::LOCATIONS as $location)
                            <option value="{{ $location }}" @selected(old('location', $menu->location) === $location)>{{ __('navigation.locations.'.$location) }}</option>
                        @endforeach
                    </select>
                </div>
                </div>
                @include('backend.menus.checkbox', ['field' => 'is_active', 'value' => $menu->is_active])
            </section>
        </div>
        <div class="card-footer"><button class="btn-admin-primary" type="submit">{{ __('cms.save') }}</button></div>
    </form>

    @if ($menu->exists)
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h5 mb-0">{{ __('navigation.items') }}</h2>
                    <a class="btn-admin-primary" href="{{ route('backend.menus.items.create', $menu) }}">{{ __('navigation.create_item') }}</a>
                </div>
                @if ($items->isEmpty())
                    <p>{{ __('navigation.no_items') }}</p>
                @else
                    <p>{{ __('navigation.order_help') }}</p>
                    <ul class="list-group menu-item-list">
                        @foreach ($items->get('', []) as $item)
                            <li class="list-group-item py-3">
                                @include('backend.menus.item-row', ['row' => $item, 'previewUrl' => $previewUrls->get($item->id), 'hasChildren' => $items->has($item->id)])
                                @if ($items->has($item->id))
                                    <ul class="menu-item-children">
                                        @foreach ($items->get($item->id) as $child)
                                            <li class="py-1">@include('backend.menus.item-row', ['row' => $child, 'previewUrl' => $previewUrls->get($child->id), 'hasChildren' => false])</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if ($items->isEmpty())
                    @include('backend.menus.delete', ['action' => route('backend.menus.destroy', $menu), 'deleteId' => 'delete-menu'])
                @else
                    <p class="mt-3 mb-0">{{ __('navigation.menu_has_items') }}</p>
                @endif
            </div>
        </div>
    @endif
@endsection

@include('backend.components.cms-assets')
