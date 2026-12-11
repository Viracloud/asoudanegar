<details @isset($deleteId) id="{{ $deleteId }}" @endisset class="mt-3">
    <summary class="text-danger">{{ __('cms.delete') }}</summary>
    <form method="POST" action="{{ $action }}" class="card-custom-p mt-2 space-y-3">
        @csrf
        @method('DELETE')
        <p>{{ __('cms.confirm_delete') }}</p>
        <button type="submit" class="btn-outline-danger-sm">{{ __('cms.delete') }}</button>
    </form>
</details>
