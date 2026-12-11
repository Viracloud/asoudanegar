<details @isset($deleteId) id="{{ $deleteId }}" @endisset class="mt-3">
    <summary class="text-danger">{{ $deleteLabel }}</summary>
    <form method="POST" action="{{ route('backend.media.destroy', $media) }}" class="card-custom-p mt-2 space-y-3">
        @csrf
        @method('DELETE')
        <p>{{ __('cms.confirm_delete') }}</p>
        <button type="submit" class="btn-outline-danger-sm">{{ $deleteLabel }}</button>
    </form>
</details>
