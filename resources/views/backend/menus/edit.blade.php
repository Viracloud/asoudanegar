@extends('backend.layouts.app')
@section('title', $menu->exists ? __('navigation.edit_menu') : __('navigation.create_menu'))
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">{{ $menu->exists ? __('navigation.edit_menu') : __('navigation.create_menu') }}</h1>
        <a href="{{ route('backend.menus.index') }}">{{ __('navigation.menus') }}</a>
    </div>
    <form class="card mb-4" method="POST" action="{{ $menu->exists ? route('backend.menus.update', $menu) : route('backend.menus.store') }}">
        @csrf
        @if ($menu->exists) @method('PUT') @endif
        <div class="card-body">
            <div class="row g-3">
                @include('backend.components.cms-field', ['field' => 'identifier', 'label' => __('navigation.attributes.identifier'), 'value' => $menu->identifier, 'limit' => 64, 'dir' => 'ltr'])
                <div class="col-12 col-md-6">
                    <label for="location" class="form-label">{{ __('navigation.attributes.location') }}</label>
                    <select id="location" name="location" class="form-select" required>
                        @foreach (\App\Models\Menu::LOCATIONS as $location)
                            <option value="{{ $location }}" @selected(old('location', $menu->location) === $location)>{{ __('navigation.locations.'.$location) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @include('backend.menus.checkbox', ['field' => 'is_active', 'value' => $menu->is_active])
        </div>
        <div class="card-footer"><button class="btn btn-primary" type="submit">{{ __('cms.save') }}</button></div>
    </form>

    @if ($menu->exists)
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h5 mb-0">{{ __('navigation.items') }}</h2>
                    <a class="btn btn-primary" href="{{ route('backend.menus.items.create', $menu) }}">{{ __('navigation.create_item') }}</a>
                </div>
                @if ($items->isEmpty())
                    <p>{{ __('navigation.no_items') }}</p>
                @else
                    <p>{{ __('navigation.order_help') }}</p>
                    <ul class="list-group">
                        @foreach ($items->get('', []) as $item)
                            <li class="list-group-item py-3">
                                @include('backend.menus.item-row', ['row' => $item])
                                @if ($items->has($item->id))
                                    <ul class="mt-2">
                                        @foreach ($items->get($item->id) as $child)
                                            <li class="py-1">@include('backend.menus.item-row', ['row' => $child])</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if ($items->isEmpty())
                    @include('backend.menus.delete', ['action' => route('backend.menus.destroy', $menu)])
                @else
                    <p class="mt-3 mb-0">{{ __('navigation.menu_has_items') }}</p>
                @endif
            </div>
        </div>
    @endif
@endsection
