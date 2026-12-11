@extends('backend.layouts.app')
@section('title', __('navigation.menus'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1"><bdi>{{ $menu->identifier }}</bdi></h1>
            <p class="mb-0">{{ __('navigation.locations.'.$menu->location) }} · {{ $menu->is_active ? __('navigation.active') : __('navigation.inactive') }}</p>
        </div>
        @include('backend.components.row-actions', [
            'label' => $menu->identifier,
            'editUrl' => route('backend.menus.edit', $menu),
            'deleteUrl' => $menu->items->isEmpty() ? route('backend.menus.edit', $menu).'#delete-menu' : null,
            'deleteDisabled' => $menu->items->isNotEmpty(),
        ])
    </div>
    <section class="card">
        <div class="card-body">
            <h2 class="h5">{{ __('navigation.items') }}</h2>
            @forelse ($menu->items->whereNull('parent_id') as $item)
                <div class="border-bottom py-3">
                    <strong><bdi>{{ $item->label(app()->getLocale()) }}</bdi></strong>
                    <span class="badge text-bg-secondary">{{ $item->is_active ? __('navigation.active') : __('navigation.inactive') }}</span>
                    <small class="d-block mt-1">{{ __('navigation.types.'.$item->link_type) }}: <bdi>{{ $item->destination }}</bdi></small>
                    @foreach ($menu->items->where('parent_id', $item->id) as $child)
                        <div class="ms-4 mt-2">↳ <bdi>{{ $child->label(app()->getLocale()) }}</bdi> <small><bdi>{{ $child->destination }}</bdi></small></div>
                    @endforeach
                </div>
            @empty
                <p>{{ __('navigation.no_items') }}</p>
            @endforelse
        </div>
    </section>
@endsection
