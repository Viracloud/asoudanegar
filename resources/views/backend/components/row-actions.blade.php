@php
    $viewUrl = $viewUrl ?? null;
    $editUrl = $editUrl ?? null;
    $deleteUrl = $deleteUrl ?? null;
    $label = $label ?? '';
    $deleteDisabled = $deleteDisabled ?? false;
@endphp
<div class="admin-row-actions" role="group" aria-label="{{ __('services.actions') }}">
    @if ($viewUrl)
        <a class="menu-item-action" href="{{ $viewUrl }}" aria-label="{{ __('navigation.actions.view', ['label' => $label]) }}"
            title="{{ __('navigation.actions.view', ['label' => $label]) }}">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
        </a>
    @endif
    @if ($editUrl)
        <a class="menu-item-action" href="{{ $editUrl }}" aria-label="{{ __('navigation.actions.edit', ['label' => $label]) }}"
            title="{{ __('navigation.actions.edit', ['label' => $label]) }}">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z"/></svg>
        </a>
    @endif
    @if ($deleteUrl && ! $deleteDisabled)
        <a class="menu-item-action menu-item-action--delete" href="{{ $deleteUrl }}"
            aria-label="{{ __('navigation.actions.delete', ['label' => $label]) }}"
            title="{{ __('navigation.actions.delete', ['label' => $label]) }}">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/></svg>
        </a>
    @elseif ($deleteDisabled)
        <span class="menu-item-action is-disabled" aria-disabled="true" title="{{ __('navigation.menu_has_items') }}"
            aria-label="{{ __('navigation.menu_has_items') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/></svg>
        </span>
    @endif
</div>
