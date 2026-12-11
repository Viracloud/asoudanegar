<div class="menu-item-row">
    <span class="badge text-bg-light menu-item-row__order" aria-label="{{ __('navigation.attributes.sort_order') }} {{ $row->sort_order }}">{{ $row->sort_order }}</span>
    <span class="menu-item-row__label"><bdi>{{ $row->label(app()->getLocale()) }}</bdi></span>
    <div class="menu-item-row__badges">
        <span class="badge text-bg-secondary">{{ $row->is_active ? __('navigation.active') : __('navigation.inactive') }}</span>
        <span class="badge text-bg-light menu-item-row__featured" @if (! $row->is_cta) aria-hidden="true" @endif>
            @if ($row->is_cta){{ __('navigation.attributes.is_cta') }}@endif
        </span>
    </div>
    <div class="menu-item-row__actions">
        @if ($previewUrl)
            <a class="menu-item-action" href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer"
                aria-label="{{ __('navigation.actions.view', ['label' => $row->label(app()->getLocale())]) }}"
                title="{{ __('navigation.actions.view', ['label' => $row->label(app()->getLocale())]) }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
            </a>
        @else
            <span class="menu-item-action is-disabled" aria-disabled="true"
                aria-label="{{ __('navigation.actions.unavailable', ['label' => $row->label(app()->getLocale())]) }}"
                title="{{ __('navigation.actions.unavailable', ['label' => $row->label(app()->getLocale())]) }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
            </span>
        @endif
        <a class="menu-item-action" href="{{ route('backend.menus.items.edit', [$menu, $row]) }}"
            aria-label="{{ __('navigation.actions.edit', ['label' => $row->label(app()->getLocale())]) }}"
            title="{{ __('navigation.actions.edit', ['label' => $row->label(app()->getLocale())]) }}">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z"/></svg>
        </a>
        @if ($hasChildren)
            <span class="menu-item-action is-disabled" aria-disabled="true"
                aria-label="{{ __('navigation.item_has_children') }}" title="{{ __('navigation.item_has_children') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/></svg>
            </span>
        @else
            <details class="menu-item-delete">
                <summary class="menu-item-action menu-item-action--delete"
                    aria-label="{{ __('navigation.actions.delete', ['label' => $row->label(app()->getLocale())]) }}"
                    title="{{ __('navigation.actions.delete', ['label' => $row->label(app()->getLocale())]) }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/></svg>
                    <span class="visually-hidden">{{ __('navigation.actions.delete', ['label' => $row->label(app()->getLocale())]) }}</span>
                </summary>
                <form method="POST" action="{{ route('backend.menus.items.destroy', [$menu, $row]) }}" class="menu-item-delete__confirm">
                    @csrf
                    @method('DELETE')
                    <p>{{ __('cms.confirm_delete') }}</p>
                    <button class="btn-outline-danger-sm" type="submit">{{ __('cms.delete') }}</button>
                </form>
            </details>
        @endif
    </div>
</div>
