<details class="mt-3">
    <summary class="text-danger">{{ $deleteLabel }}</summary>
    <form method="POST" action="{{ route('backend.media.destroy', $media) }}" class="mt-2">
        @csrf
        @method('DELETE')
        <p>{{ __('cms.confirm_delete') }}</p>
        <button type="submit" class="btn btn-danger">{{ $deleteLabel }}</button>
    </form>
</details>
