@extends('backend.layouts.app')
@section('title', __('navigation.menus'))
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">{{ __('navigation.menus') }}</h1>
        @unless ($menus->count() === count(\App\Models\Menu::LOCATIONS))
            <a class="btn btn-primary" href="{{ route('backend.menus.create') }}">{{ __('navigation.create_menu') }}</a>
        @endunless
    </div>
    @forelse ($menus as $menu)
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap align-items-center gap-3">
                <bdi>{{ $menu->identifier }}</bdi>
                <span>{{ __('navigation.locations.'.$menu->location) }}</span>
                <span class="badge text-bg-secondary">{{ $menu->items_count }}</span>
                <span>{{ $menu->is_active ? __('navigation.active') : __('navigation.inactive') }}</span>
                <div class="ms-auto">
                    @include('backend.components.row-actions', [
                        'label' => $menu->identifier,
                        'viewUrl' => route('backend.menus.show', $menu),
                        'editUrl' => route('backend.menus.edit', $menu),
                        'deleteUrl' => $menu->items_count === 0 ? route('backend.menus.edit', $menu).'#delete-menu' : null,
                        'deleteDisabled' => $menu->items_count > 0,
                    ])
                </div>
            </div>
        </div>
    @empty
        <p>{{ __('navigation.no_menus') }}</p>
    @endforelse
@endsection
