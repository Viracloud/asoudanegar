<div class="d-flex flex-wrap align-items-center gap-2">
    <span class="badge text-bg-light" aria-label="{{ __('navigation.attributes.sort_order') }} {{ $row->sort_order }}">{{ $row->sort_order }}</span>
    <a class="text-break" href="{{ route('backend.menus.items.edit', [$menu, $row]) }}"><bdi>{{ $row->label(app()->getLocale()) }}</bdi></a>
    <span class="badge text-bg-secondary">{{ $row->is_active ? __('navigation.active') : __('navigation.inactive') }}</span>
    @if ($row->is_cta)
        <span class="badge text-bg-light">{{ __('navigation.attributes.is_cta') }}</span>
    @endif
</div>
