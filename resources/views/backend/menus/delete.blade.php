<details class="mt-3">
    <summary class="text-danger">{{ __('cms.delete') }}</summary>
    <form method="POST" action="{{ $action }}" class="mt-2">
        @csrf
        @method('DELETE')
        <p>{{ __('cms.confirm_delete') }}</p>
        <button type="submit" class="btn btn-danger">{{ __('cms.delete') }}</button>
    </form>
</details>
