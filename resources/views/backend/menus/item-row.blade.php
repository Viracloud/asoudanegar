<div class="menu-item-row">
    <span class="badge text-bg-light menu-item-row__order" aria-label="{{ __('navigation.attributes.sort_order') }} {{ $row->sort_order }}">{{ $row->sort_order }}</span>
    <a class="menu-item-row__label" href="{{ route('backend.menus.items.edit', [$menu, $row]) }}"><bdi>{{ $row->label(app()->getLocale()) }}</bdi></a>
    <div class="menu-item-row__badges">
        <span class="badge text-bg-secondary">{{ $row->is_active ? __('navigation.active') : __('navigation.inactive') }}</span>
        <span class="badge text-bg-light menu-item-row__featured" @if (! $row->is_cta) aria-hidden="true" @endif>
            @if ($row->is_cta){{ __('navigation.attributes.is_cta') }}@endif
        </span>
    </div>
</div>
